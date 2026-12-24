<?php
namespace App\Support;
use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
use Illuminate\Support\Facades\Schema;
class RapidCalcAds {
 public const PLACEMENTS=[
  'home_top'=>'Homepage — below header (top banner)',
  'home_after'=>'Homepage — after calculator workspace',
  'calculator_after'=>'Calculator — after calculator and results',
  'calculator_content'=>'Calculator guide — after section two (4+ sections)',
  'category_content'=>'Category — between topic groups and tool list',
  'blog_content'=>'Blog — after section two (4+ sections)',
  'guide_content'=>'Standalone guide — after section two (4+ sections)',
 ];
 public static function eligibleRequest(): bool{
  return !request()->is('admin','admin/*')&&!(auth()->check()&&(bool)auth()->user()->getRawOriginal('is_rapidcalc_admin'));
 }
 private static function snapshot(): array{
  $key='_rapidcalc_ads_snapshot';
  if(!request()->attributes->has($key)){
   $snapshot=['settings'=>null,'units'=>collect(),'publisher'=>null];
   if(Schema::hasTable('ad_settings')&&Schema::hasTable('ads')){
    $settings=RapidCalcAdSetting::find(1);
    $snapshot['publisher']=$settings?->publisher_id;
    if($settings?->enabled){$snapshot['settings']=$settings;$snapshot['units']=RapidCalcAd::where('enabled',true)->get()->keyBy('placement');}
   }
   request()->attributes->set($key,$snapshot);
  }
  return request()->attributes->get($key);
 }
 public static function headPublisherId(): ?string {
  if(!self::eligibleRequest())return null;
  $publisher=self::snapshot()['publisher'];
  return is_string($publisher)&&preg_match('/^ca-pub-\d{16}$/D',$publisher)?$publisher:null;
 }
 public static function settings(): ?RapidCalcAdSetting {
  return self::eligibleRequest()?self::snapshot()['settings']:null;
 }
 public static function slot(string $placement): ?array {
  if(!array_key_exists($placement,self::PLACEMENTS)||!self::eligibleRequest())return null;
  $snapshot=self::snapshot();$ad=$snapshot['units']->get($placement);if(!$ad)return null;
  if($ad->provider==='adsense'&&!preg_match('/^ca-pub-\d{16}$/',$snapshot['settings']->publisher_id??''))return null;
  return ['ad'=>$ad,'settings'=>$snapshot['settings']];
 }
}
