<?php
namespace App\Http\Controllers;
use App\Models\RapidCalcPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RapidCalcAdminController extends Controller {
 public function loginForm() { return response()->view('rapidcalc-admin.login')->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store'); }
 public function login(Request $request) {
  $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
  if (!Auth::attempt([...$credentials,'is_rapidcalc_admin'=>true])) {
   return back()->withErrors(['email'=>'Invalid administrator credentials.'])->onlyInput('email');
  }
  $request->session()->regenerate();
  return redirect()->route('rapidcalc.admin.index');
 }
 public function logout(Request $request) {
  Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
  return redirect()->route('rapidcalc.admin.login');
 }
 public function index() { return app(\App\Http\Controllers\RapidCalcLibraryController::class)->index(request(),'pages'); }

 public function create() {return view('rapidcalc-admin.edit',['page'=>null]);}
 public function store(Request $request) {
  $data=$request->validate([
   'title'=>'required|string|max:200','description'=>'required|string|max:1000',
   'seo_title'=>'required|string|max:255','seo_description'=>'required|string|max:500',
   'slug'=>['required','string','max:160','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','unique:rapidcalc_pages,slug',\Illuminate\Validation\Rule::notIn(\App\Support\RapidCalcUrl::reserved())],
   'category'=>['required',\Illuminate\Validation\Rule::in(['utility','math','finance','health','everyday','construction','converters','science','sports'])],
   'engine'=>['required',\Illuminate\Validation\Rule::in(array_keys(\App\Support\RapidCalcRegistry::all()))],
   'published'=>'sometimes|boolean','sections'=>'required|array|min:1|max:15',
   'sections.*.heading'=>'required|string|max:180','sections.*.body'=>'required|string|max:12000',
  ]);
  $data['published']=$request->boolean('published');
  $data['public_path']=\App\Support\RapidCalcUrl::path($data['category'],$data['slug']);
  if ($data['slug']==='ratio-calculator') return back()->withErrors(['slug'=>'Reserved calculator URL.'])->withInput();
  $page=new RapidCalcPage; $page->forceFill($data)->save();
  return redirect()->route('rapidcalc.admin.edit',$page)->with('status','Calculator created.');
 }
 public function edit(RapidCalcPage $page) {return view('rapidcalc-admin.edit',compact('page'));}

 public function update(Request $request,RapidCalcPage $page) {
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
  $count=RapidCalcPage::whereKey($page->id)->where('updated_at',$request->input('updated_at'))
   ->update([...$data,'sections'=>json_encode($sections),'updated_at'=>now()->max($page->updated_at->addSecond())]);
  if (!$count) return back()->withErrors(['conflict'=>'This page changed in another session. Reload before editing again.'])->withInput();
  return redirect()->route('rapidcalc.admin.edit',$page)->with('status','Saved. Public content updates immediately.');
 }
 public function preview(RapidCalcPage $page) {
  return response()->view('calculators.show',\App\Support\RapidCalcRegistry::viewData($page))
   ->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store');
 }
}
