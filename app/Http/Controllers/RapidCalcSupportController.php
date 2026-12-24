<?php
namespace App\Http\Controllers;
use App\Models\RapidCalcSupportMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class RapidCalcSupportController extends Controller {
 public function contact(){return $this->form('contact');}
 public function bug(Request $r){return $this->form('bug',self::pagePath($r->query('page')));}
 private function form(string $kind,?string $page=null){return response()->view('support.form',['kind'=>$kind,'pagePath'=>$page,'canonicalUrl'=>route('rapidcalc.support.'.$kind)])->header('Cache-Control','private, no-store');}
 // Store local paths only; never fetch URLs or store query strings/fragments.
 public static function pagePath($value): ?string {
  if(!is_string($value)||strlen($value)>1500)return null;$value=trim($value);if($value==='')return null;
  if(str_starts_with($value,'http://')||str_starts_with($value,'https://')){if(strtolower(parse_url($value,PHP_URL_HOST)??'')!==strtolower(request()->getHost()))return null;$value=parse_url($value,PHP_URL_PATH)?:'/';}
  $value=explode('#',explode('?',$value,2)[0],2)[0];
  return preg_match('~^/(?!/)[a-zA-Z0-9/_\-.%]*$~D',$value)&&strlen($value)<=500?$value:null;
 }
 public function store(Request $r){
  abort_unless(in_array($r->route('kind'),['contact','bug'],true),404);$kind=$r->route('kind');
  if($r->filled('company_website'))return redirect()->route('rapidcalc.support.'.$kind)->with('support_received','Message received.');
  $d=$r->validate(['name'=>'required|string|max:100','email'=>[$kind==='contact'?'required':'nullable','email:rfc','max:254'],'subject'=>'required|string|max:160','message'=>'required|string|min:10|max:6000','page_path'=>[$kind==='bug'?'required':'nullable','string','max:1500',function($attribute,$value,$fail){if($value && !self::pagePath($value))$fail('Use a calculator path or a URL from this website.');}],'inputs'=>'nullable|string|max:2000','expected'=>'nullable|string|max:2000','actual'=>'nullable|string|max:2000','consent'=>'accepted']);
  $reference=(string)Str::uuid();RapidCalcSupportMessage::create(['reference'=>$reference,'kind'=>$kind,'name'=>$d['name'],'email'=>$d['email']??null,'subject'=>$d['subject'],'page_path'=>self::pagePath($d['page_path']??null),'message'=>$d['message'],'inputs'=>$kind==='bug'?($d['inputs']??null):null,'expected'=>$kind==='bug'?($d['expected']??null):null,'actual'=>$kind==='bug'?($d['actual']??null):null,'status'=>'new']);
  return redirect()->route('rapidcalc.support.'.$kind)->with('support_received','Message saved. Reference: '.$reference);
 }
 public function index(Request $r){$status=$r->query('status','all');$kind=$r->query('kind','all');$q=RapidCalcSupportMessage::query();if(array_key_exists($status,RapidCalcSupportMessage::STATUSES))$q->where('status',$status);if(in_array($kind,['contact','bug'],true))$q->where('kind',$kind);return view('rapidcalc-admin.support-index',['messages'=>$q->orderByDesc('id')->paginate(25)->withQueryString(),'filterStatus'=>$status,'filterKind'=>$kind]);}
 public function show(RapidCalcSupportMessage $support){return view('rapidcalc-admin.support-show',['message'=>$support]);}
 public function update(Request $r,RapidCalcSupportMessage $support){
  $d=$r->validate(['status'=>['required',Rule::in(array_keys(RapidCalcSupportMessage::STATUSES))],'version'=>'required|string|size:64']);
  $saved=\Illuminate\Support\Facades\DB::transaction(function()use($support,$d){
   $current=RapidCalcSupportMessage::whereKey($support->id)->lockForUpdate()->firstOrFail();
   $token=hash('sha256',$current->id.'|'.$current->status.'|'.$current->getRawOriginal('updated_at'));
   if(!hash_equals($token,$d['version']))return false;
   $current->status=$d['status'];$current->save();return true;
  });
  if(!$saved)return back()->withErrors(['status'=>'This message changed. Reload before saving again.']);
  return back()->with('status','Support status updated.');
 }
}
