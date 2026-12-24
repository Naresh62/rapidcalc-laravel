<?php
namespace App\Http\Controllers;
use App\Models\RapidCalcPage;
use App\Models\RapidCalcGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Support\CalculatorGroveActivity as Activity;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveAuthors as Authors;
class RapidCalcLibraryController extends Controller {
 private function model(string $kind): string {abort_unless(in_array($kind,['pages','guides'],true),404);return $kind==='pages'?RapidCalcPage::class:RapidCalcGuide::class;}
 public function index(Request $request,string $kind='pages') {
  $model=$this->model($kind);$isPages=$kind==='pages';
  $filters=$request->validate(['q'=>'nullable|string|max:120','status'=>['nullable',Rule::in(['all','published','draft'])], 'category'=>['nullable',Rule::in(['utility','math','finance','health','everyday','construction','converters','science','sports'])], 'engine'=>'nullable|string|max:80','sort'=>['nullable',Rule::in(['title','recent','oldest','drafts'])],'per_page'=>['nullable',Rule::in([25,50,100])]]);
  $query=$model::query();if(!$isPages)Authors::ownsOnly($query,$request->user());$q=trim($filters['q']??'');
  if($q!=='')$query->where(function($search)use($q,$isPages){$search->where('title','like','%'.$q.'%')->orWhere('slug','like','%'.$q.'%');if($isPages)$search->orWhere('engine','like','%'.$q.'%');});
  if(in_array($filters['status']??'all',['published','draft'],true))$query->where('published',$filters['status']==='published');
  if($isPages&&($filters['category']??'')!=='')$query->where('category',$filters['category']);
  if($isPages&&($filters['engine']??'')!=='')$query->where('engine',$filters['engine']);
  switch($filters['sort']??'title'){case 'recent':$query->orderByDesc('updated_at');break;case 'oldest':$query->orderBy('updated_at');break;case 'drafts':$query->orderBy('published')->orderBy('title');break;default:$query->orderBy('title');}
  $items=$query->orderBy('id')->paginate((int)($filters['per_page']??25))->withQueryString();
  $countQuery=$model::query();if(!$isPages)Authors::ownsOnly($countQuery,$request->user());
  $counts=['total'=>(clone $countQuery)->count(),'published'=>(clone $countQuery)->where('published',true)->count(),'draft'=>(clone $countQuery)->where('published',false)->count()];
  $engines=$isPages?$model::query()->distinct()->orderBy('engine')->pluck('engine'):collect();
  return response()->view('rapidcalc-admin.library',compact('kind','isPages','filters','items','counts','engines'))->header('Cache-Control','no-store')->header('X-Robots-Tag','noindex, nofollow');
 }
 public function bulk(Request $request,string $kind) {
  $model=$this->model($kind);abort_unless(Access::allows($request->user(),$kind==='pages'?'calculators.publish':'guides.publish'),403);
  $data=$request->validate(['action'=>['required',Rule::in(['publish','draft'])],'ids'=>'required|array|min:1|max:100','ids.*'=>'required|integer|min:1|distinct','versions'=>'required|array|max:100','versions.*'=>'required|string|max:64']);
  $ids=array_map('intval',$data['ids']);$changed=0;
  DB::transaction(function()use($model,$ids,$data,$kind,$request,&$changed){
   $rows=$model::whereKey($ids)->orderBy('id')->lockForUpdate()->get();
   if($kind==='guides')foreach($rows as $row)Authors::assertAccess($request->user(),$row);
   if($rows->count()!==count($ids))throw ValidationException::withMessages(['selection'=>'A selected row no longer exists. Reload the library. Nothing changed.']);
   foreach($rows as $row){
    $expected=$data['versions'][$row->id]??null;
    if($expected===null||!hash_equals((string)$row->getRawOriginal('updated_at'),$expected))throw ValidationException::withMessages(['selection'=>'A selected row changed in another session. Reload the library and select again. Nothing changed.']);
    if($data['action']==='publish'){
     $rules=['title'=>'required|string|max:200','seo_title'=>'required|string|max:255','seo_description'=>'required|string|max:500','sections'=>'required|array|min:1|max:15','sections.*.heading'=>'required|string|max:180','sections.*.body'=>'required|string|max:'.($kind==='pages'?'12000':'20000')];
     $rules[$kind==='pages'?'description':'excerpt']='required|string|max:1000';
     if($kind==='pages')$rules['engine']=['required',Rule::in(array_keys(\App\Support\RapidCalcRegistry::all()))];
     if(Validator::make($row->toArray(),$rules)->fails())throw ValidationException::withMessages(['selection'=>'Selected content is incomplete or uses an unavailable engine. Edit and preview each selected draft before publishing. Nothing changed.']);
    }
   }
   foreach($rows as $row){
    $published=$data['action']==='publish';if((bool)$row->published===$published)continue;
    $values=['published'=>$published,'updated_at'=>now()->max($row->updated_at->copy()->addSecond())];
    if($kind==='guides'&&$published&&!$row->published_at)$values['published_at']=now();
    $count=$model::whereKey($row->id)->where('updated_at',$row->getRawOriginal('updated_at'))->update($values);
    if(!$count)throw ValidationException::withMessages(['selection'=>'Content changed during this action. Reload and try again. Nothing changed.']);
    Activity::record($published?'published':'unpublished',$kind==='pages'?'calculator':'guide',$row->id);$changed++;
   }
  });
  $route=$kind==='pages'?'rapidcalc.admin.index':'rapidcalc.admin.guides.index';
  return redirect()->route($route)->with('status',$changed.' selected '.($kind==='pages'?'calculator(s)':'guide(s)').($data['action']==='publish'?' published.':' moved to draft.').' Other content was preserved.');
 }
}
