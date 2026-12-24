<?php
namespace App\Support;
use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
use Illuminate\Support\Facades\Schema;
class RapidCalcAds {
 public const PLACEMENTS=['calculator_after'=>'After calculator and results','calculator_content'=>'Inside calculator guide (after section 2, at least 4 sections)','guide_content'=>'Inside standalone guide (after section 2, at least 4 sections)','home_after'=>'Homepage, after calculator workspace'];
 public static function slot(string $placement): ?array {
  if(!array_key_exists($placement,self::PLACEMENTS)||request()->is('admin','admin/*')||(auth()->check()&&(bool)auth()->user()->getRawOriginal('is_rapidcalc_admin')))return null;
  $key='_rapidcalc_ads_snapshot';
  if(!request()->attributes->has($key)){
   $snapshot=['settings'=>null,'units'=>collect()];
   if(Schema::hasTable('rapidcalc_ad_settings')&&Schema::hasTable('rapidcalc_ads')){
    $settings=RapidCalcAdSetting::find(1);
    if($settings?->enabled)$snapshot=['settings'=>$settings,'units'=>RapidCalcAd::where('enabled',true)->get()->keyBy('placement')];
   }
   request()->attributes->set($key,$snapshot);
  }
  $snapshot=request()->attributes->get($key);$ad=$snapshot['units']->get($placement);if(!$ad)return null;
  if($ad->provider==='adsense'&&!preg_match('/^ca-pub-\d{16}$/',$snapshot['settings']->publisher_id??''))return null;
  return ['ad'=>$ad,'settings'=>$snapshot['settings']];
 }
}
