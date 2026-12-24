<?php
namespace App\Http\Controllers;
use App\Models\RapidCalcPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveActivity as Activity;
use App\Support\CalculatorGroveImpersonation as Switcher;
use Illuminate\Support\Facades\DB;
class RapidCalcAdminController extends Controller {
 public function loginForm() { if(Switcher::active(request()))return redirect()->route('rapidcalc.admin.index'); return response()->view('rapidcalc-admin.login')->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store'); }
 public function login(Request $request) {
  if(Switcher::active($request))return redirect()->route('rapidcalc.admin.index');
  $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
  if (!Auth::attempt([...$credentials,'is_rapidcalc_admin'=>true])) {
   return back()->withErrors(['email'=>'Invalid administrator credentials.'])->onlyInput('email');
  }
  if (!Access::role(Auth::user())) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return back()->withErrors(['email'=>'Invalid administrator credentials.'])->onlyInput('email'); }
  $request->session()->regenerate();
  Activity::record('signed_in','team_user',Auth::id());
  return redirect()->route((bool)Auth::user()->getRawOriginal('admin_must_change_password')?'rapidcalc.admin.account':'rapidcalc.admin.index');
 }
 public function logout(Request $request) {
  if(Switcher::active($request)){
   $owner=Switcher::returnOwner($request);
   if($owner)Activity::recordFor((int)$owner->id,'impersonation_signed_out','team_user',(int)$request->user()->id);
   Switcher::abandon($request);
   return redirect()->route('rapidcalc.admin.login');
  }
  Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
  return redirect()->route('rapidcalc.admin.login');
 }
 public function index() { if(!Access::allows(auth()->user(),'calculators'))return redirect()->route('rapidcalc.admin.blog.index'); return app(\App\Http\Controllers\RapidCalcLibraryController::class)->index(request(),'pages'); }

 public function create() {return view('rapidcalc-admin.edit',['page'=>null]);}
 public function store(Request $request) {
  $data=$request->validate([
   'title'=>'required|string|max:200','description'=>'required|string|max:1000',
   'seo_title'=>'required|string|max:255','seo_description'=>'required|string|max:500',
   'slug'=>['required','string','max:160','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','unique:pages,slug',\Illuminate\Validation\Rule::notIn(\App\Support\RapidCalcUrl::reserved())],
   'category'=>['required',\Illuminate\Validation\Rule::in(['utility','math','finance','health','everyday','construction','converters','science','sports'])],
   'engine'=>['required',\Illuminate\Validation\Rule::in(array_keys(\App\Support\RapidCalcRegistry::all()))],
   'published'=>'sometimes|boolean','sections'=>'required|array|min:1|max:15',
   'sections.*.heading'=>'required|string|max:180','sections.*.body'=>'required|string|max:12000',
  ]);
  $data['published']=$request->boolean('published');
  abort_if($data['published']&&!Access::allows($request->user(),'calculators.publish'),403);
  $data['public_path']=\App\Support\RapidCalcUrl::path($data['category'],$data['slug']);
  if ($data['slug']==='ratio-calculator') return back()->withErrors(['slug'=>'Reserved calculator URL.'])->withInput();
  $page=DB::transaction(function()use($data){$page=new RapidCalcPage; $page->forceFill($data)->save(); Activity::record($data['published']?'created_published':'created_draft','calculator',$page->id);return $page;});
  return redirect()->route('rapidcalc.admin.edit',$page)->with('status','Calculator created.');
 }
 public function edit(RapidCalcPage $page) {abort_if($page->published&&!Access::allows(auth()->user(),'calculators.publish'),403);return view('rapidcalc-admin.edit',compact('page'));}

 public function update(Request $request,RapidCalcPage $page) {
  $publisher=Access::allows($request->user(),'calculators.publish');
  abort_if(!$publisher&&($page->published||$request->boolean('published')),403);
  $data=$request->validate([
   'title'=>'required|string|max:200','description'=>'required|string|max:1000',
   'seo_title'=>'required|string|max:255','seo_description'=>'required|string|max:500',
   'published'=>'sometimes|boolean','sections'=>'required|array|max:15',
   'sections.*.heading'=>'required|string|max:180','sections.*.body'=>'required|string|max:12000',
   'updated_at'=>'required|string',
   'engine'=>['sometimes',\Illuminate\Validation\Rule::in(array_keys(\App\Support\RapidCalcRegistry::all()))],
  ]);
  if (isset($data['engine']) && $data['engine']!==$page->engine && ($page->published || $request->boolean('published'))) {
   return back()->withErrors(['engine'=>'Unpublish and save first. Change the engine while remaining draft, preview, then publish in a separate save.'])->withInput();
  }
  $sections=$data['sections']; unset($data['updated_at']);
  $data['sections']=$sections; $data['published']=$request->boolean('published');
  $count=DB::transaction(function()use($page,$request,$data,$sections,$publisher){
   $q=RapidCalcPage::whereKey($page->id)->where('updated_at',$request->input('updated_at'));if(!$publisher)$q->where('published',false);
   $count=$q->update([...$data,'sections'=>json_encode($sections),'updated_at'=>now()->max($page->updated_at->addSecond())]);
   if($count)Activity::record($data['published']?'saved_published':'saved_draft','calculator',$page->id);return $count;
  });
  if (!$count) return back()->withErrors(['conflict'=>'This page changed in another session. Reload before editing again.'])->withInput();
  return redirect()->route('rapidcalc.admin.edit',$page)->with('status','Saved. Public content updates immediately.');
 }
 public function preview(RapidCalcPage $page) {
  return response()->view('calculators.show',\App\Support\RapidCalcRegistry::viewData($page))
   ->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store');
 }
}
