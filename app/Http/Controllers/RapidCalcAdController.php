<?php
namespace App\Http\Controllers;
use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
use App\Support\RapidCalcAds;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class RapidCalcAdController extends Controller {
 private function conflict(): never {throw ValidationException::withMessages(['conflict'=>'This ad/settings changed elsewhere. Reload before saving again.']);}
 public function index(){return response()->view('rapidcalc-admin.ads.index',['ads'=>RapidCalcAd::orderBy('placement')->get(),'settings'=>RapidCalcAdSetting::findOrFail(1)])->header('Cache-Control','no-store');}
 public function create(){return view('rapidcalc-admin.ads.edit',['ad'=>null]);}
 public function edit(RapidCalcAd $ad){return view('rapidcalc-admin.ads.edit',compact('ad'));}
 private function validated(Request $r,?RapidCalcAd $ad=null): array {
  $data=$r->validate(['name'=>'required|string|max:120','placement'=>['required',Rule::in(array_keys(RapidCalcAds::PLACEMENTS)),Rule::unique('ads','placement')->ignore($ad?->id)],'provider'=>['required',Rule::in(['adsense','banner','custom'])],'enabled'=>'sometimes|boolean','devices'=>['required',Rule::in(['both','mobile','desktop'])],'slot_id'=>'nullable|required_if:provider,adsense|regex:/^\d{1,32}$/','image_url'=>'nullable|required_if:provider,banner|url:https|max:2000','target_url'=>'nullable|required_if:provider,banner|url:https|max:2000','code'=>'nullable|required_if:provider,custom|string|max:20000','mobile_height'=>'required|integer|min:50|max:600','desktop_height'=>'required|integer|min:50|max:600','updated_at'=>($ad?'required':'nullable').'|string|max:64']);
  $data['enabled']=$r->boolean('enabled');unset($data['updated_at']);
  if($data['provider']==='adsense'&&$data['enabled']&&!preg_match('/^ca-pub-\d{16}$/',RapidCalcAdSetting::findOrFail(1)->publisher_id??''))throw ValidationException::withMessages(['slot_id'=>'Save your AdSense publisher ID in Ads settings before enabling this unit.']);
  if($data['provider']!=='custom')$data['code']=null;if($data['provider']!=='banner'){$data['image_url']=null;$data['target_url']=null;}if($data['provider']!=='adsense')$data['slot_id']=null;return $data;
 }
 public function store(Request $r){RapidCalcAd::create($this->validated($r));return redirect()->route('rapidcalc.admin.ads.index')->with('status','Ad placement created. Master switch controls live delivery.');}
 public function update(Request $r,RapidCalcAd $ad){$data=$this->validated($r,$ad);$data['updated_at']=now()->max($ad->updated_at->copy()->addSecond());if(!RapidCalcAd::whereKey($ad->id)->where('updated_at',$r->input('updated_at'))->update($data))$this->conflict();return redirect()->route('rapidcalc.admin.ads.index')->with('status','Ad placement updated.');}
 public function destroy(Request $r,RapidCalcAd $ad){$r->validate(['updated_at'=>'required|string|max:64']);if(!RapidCalcAd::whereKey($ad->id)->where('updated_at',$r->input('updated_at'))->delete())$this->conflict();return redirect()->route('rapidcalc.admin.ads.index')->with('status','Ad placement removed.');}
 public function settings(Request $r){$data=$r->validate(['enabled'=>'sometimes|boolean','publisher_id'=>'nullable|required_if:consent_mode,provider_head|regex:/^ca-pub-\d{16}$/D','consent_mode'=>['required',Rule::in(['event','provider','provider_head'])],'consent_ready'=>'accepted_if:consent_mode,provider,provider_head','updated_at'=>'required|string|max:64']);$s=RapidCalcAdSetting::findOrFail(1);$values=['enabled'=>$r->boolean('enabled'),'publisher_id'=>$data['publisher_id']??null,'consent_mode'=>$data['consent_mode'],'updated_at'=>now()->max($s->updated_at->copy()->addSecond())];if(!RapidCalcAdSetting::whereKey(1)->where('updated_at',$data['updated_at'])->update($values))$this->conflict();return redirect()->route('rapidcalc.admin.ads.index')->with('status','Ad settings saved.');}
}
