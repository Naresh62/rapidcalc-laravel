<?php
namespace App\Http\Controllers;
use App\Models\RapidCalcGuide;
use App\Models\RapidCalcPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveActivity as Activity;
use App\Support\CalculatorGroveAuthors as Authors;
class RapidCalcGuideController extends Controller {
 public function index(){return view('guides.index',['guides'=>RapidCalcGuide::where('published',true)->latest('published_at')->paginate(12),'canonicalUrl'=>rtrim(url('/guides'),'/').'/']);}
 public function show(string $slug){$guide=RapidCalcGuide::where('slug',$slug)->where('published',true)->firstOrFail();return view('guides.show',$this->viewData($guide));}
 private function viewData(RapidCalcGuide $guide): array {
  $calculator=$guide->calculator()->where('published',true)->first();
  return ['guide'=>$guide,'relatedCalculator'=>$calculator,'canonicalUrl'=>$guide->publicUrl()];
 }
 public function adminIndex() { return app(\App\Http\Controllers\RapidCalcLibraryController::class)->index(request(),'guides'); }
 public function create(){abort_if(\App\Support\CalculatorGroveImpersonation::active(request()),403,'Return to your own account before creating guides.');return view('rapidcalc-admin.guides.edit',['guide'=>null,'calculators'=>RapidCalcPage::orderBy('title')->get()]);}
 public function edit(RapidCalcGuide $guide){Authors::assertAccess(auth()->user(),$guide);abort_if($guide->published&&!Access::allows(auth()->user(),'guides.publish'),403);return view('rapidcalc-admin.guides.edit',['guide'=>$guide,'calculators'=>RapidCalcPage::orderBy('title')->get()]);}
 private function validated(Request $request,bool $creating): array {
  $rules=['title'=>'required|string|max:200','excerpt'=>'required|string|max:1000','seo_title'=>'required|string|max:255','seo_description'=>'required|string|max:500',
   'related_calculator_id'=>['nullable','integer',Rule::exists('pages','id')],
   'sections'=>'required|array|min:1|max:15','sections.*.heading'=>'required|string|max:180','sections.*.body'=>'required|string|max:20000',
   'source_urls'=>'nullable|string|max:3000','published'=>'sometimes|boolean'];
  if($creating)$rules['slug']=['required','string','max:160','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','unique:guides,slug'];
  else $rules['updated_at']='required|string';
  $data=$request->validate($rules);$sources=[];
  foreach(preg_split('/\R/',trim($data['source_urls']??''),-1,PREG_SPLIT_NO_EMPTY) as $url){
   $url=trim($url);$scheme=strtolower(parse_url($url,PHP_URL_SCHEME)??'');
   if(!filter_var($url,FILTER_VALIDATE_URL)||!in_array($scheme,['https','http'],true))throw \Illuminate\Validation\ValidationException::withMessages(['source_urls'=>'Use complete http/https source URLs, one per line.']);
   $sources[]=$url;
  }
  if(count($sources)>10)throw \Illuminate\Validation\ValidationException::withMessages(['source_urls'=>'Use at most 10 source URLs.']);
  unset($data['source_urls']);$data['sources']=array_values(array_unique($sources));$data['published']=$request->boolean('published');abort_if($data['published']&&!Access::allows($request->user(),'guides.publish'),403);return $data;
 }
 public function store(Request $request){$data=$this->validated($request,true);$assignment=Authors::assignment($request);$data=[...$data,...$assignment,...Authors::review($request,$assignment)];$guide=DB::transaction(function()use($data){$guide=new RapidCalcGuide;$guide->forceFill([...$data,'published_at'=>$data['published']?now():null])->save();Activity::record($data['published']?'created_published':'created_draft','guide',$guide->id);if($data['reviewed_at'])Activity::record('reviewed','guide',$guide->id);return $guide;});return redirect()->route('rapidcalc.admin.guides.edit',$guide)->with('status','Guide created.');}
 public function update(Request $request,RapidCalcGuide $guide){
  Authors::assertAccess($request->user(),$guide);
  $publisher=Access::allows($request->user(),'guides.publish');abort_if(!$publisher&&($guide->published||$request->boolean('published')),403);
  $data=$this->validated($request,false);$assignment=Authors::assignment($request,$guide);$data=[...$data,...$assignment,...Authors::review($request,$assignment)];$expected=$data['updated_at'];unset($data['updated_at']);
  $data['published_at']=$guide->published_at ?? ($data['published']?now():null);
  $data['sections']=json_encode($data['sections']);$data['sources']=json_encode($data['sources']);
  $data['updated_at']=now()->max($guide->updated_at->addSecond());
  $count=DB::transaction(function()use($guide,$expected,$data,$publisher){$q=Authors::ownsOnly(RapidCalcGuide::whereKey($guide->id)->where('updated_at',$expected),auth()->user());if(!$publisher)$q->where('published',false);$n=$q->update($data);if($n){Activity::record($data['published']?'saved_published':'saved_draft','guide',$guide->id);if($data['reviewed_at'])Activity::record('reviewed','guide',$guide->id);}return $n;});
  if(!$count)return back()->withErrors(['conflict'=>'This guide changed elsewhere. Reload before saving again.'])->withInput();
  return redirect()->route('rapidcalc.admin.guides.edit',$guide)->with('status','Guide saved.');
 }
 public function preview(RapidCalcGuide $guide){Authors::assertAccess(auth()->user(),$guide);return response()->view('guides.show',$this->viewData($guide))->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store');}
}
