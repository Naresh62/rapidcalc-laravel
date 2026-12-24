<?php
namespace App\Support;
use App\Models\CalculatorGroveCampaign;
final class CalculatorGroveSponsorships {
    public const PLACEMENTS=[
        'home_top'=>'Homepage — below header (top banner)',
        'home_after'=>'Homepage — after calculator workspace',
        'calculator_after'=>'Calculator — below results',
        'calculator_content'=>'Calculator guide — after section two',
        'category_content'=>'Category — after topic groups',
        'blog_content'=>'Blog — after section two',
        'guide_content'=>'Guide — after section two',
    ];
    public static function calculatorContext(array $calculator): array{
        return ['kind'=>'calculator','slug'=>$calculator['slug']??null,'category'=>RapidCalcSilos::category($calculator)];
    }
    public static function httpsUrl(?string $url): bool {
        if(!$url||!filter_var($url,FILTER_VALIDATE_URL))return false;
        $parts=parse_url($url);
        return is_array($parts)&&strtolower($parts['scheme']??'')==='https'&&!empty($parts['host'])&&!isset($parts['user'])&&!isset($parts['pass']);
    }
    public static function matches(CalculatorGroveCampaign $campaign,string $placement,array $context): bool {
        if(!in_array($placement,$campaign->placements??[],true))return false;
        return match($campaign->scope_type){
            'all'=>true,
            'category'=>$campaign->scope_value===($context['category']??null),
            'calculator','blog','guide'=>$campaign->scope_type===($context['kind']??null)&&$campaign->scope_value===($context['slug']??null),
            default=>false,
        };
    }
    public static function ready(CalculatorGroveCampaign $campaign): bool {
        if(!self::httpsUrl($campaign->target_url)||!in_array($campaign->devices,['both','desktop','mobile'],true))return false;
        if($campaign->creative_type==='card')return true;
        return $campaign->creative_type==='image'&&CalculatorGroveSponsorImages::validPath($campaign->desktop_image)
            &&(int)$campaign->desktop_width>0&&(int)$campaign->desktop_height>0
            &&(!$campaign->mobile_image||(CalculatorGroveSponsorImages::validPath($campaign->mobile_image)&&(int)$campaign->mobile_width>0&&(int)$campaign->mobile_height>0));
    }
    public static function slot(string $placement,array $context=[]): ?CalculatorGroveCampaign {
        if(!isset(self::PLACEMENTS[$placement])||RapidCalcDemoAds190::enabled()||!RapidCalcAds::eligibleRequest())return null;
        $settings=RapidCalcAds::settings();
        if(!$settings?->enabled||!($settings->sponsorships_enabled??false))return null;
        $key='_cg_sponsor_candidates_v166';
        if(!request()->attributes->has($key)){
            $today=now('UTC')->toDateString();
            $items=CalculatorGroveCampaign::query()->where('enabled',true)
                ->where('starts_on','<=',$today)->where('ends_on','>=',$today)
                ->whereHas('brand',fn($q)=>$q->where('enabled',true))
                ->with('brand:id,name,enabled')->orderByDesc('priority')->orderBy('id')->get();
            request()->attributes->set($key,$items);
        }
        foreach(request()->attributes->get($key) as $campaign)
            if(self::matches($campaign,$placement,$context)&&self::ready($campaign))return $campaign;
        return null;
    }
    public static function state(CalculatorGroveCampaign $campaign,bool $master,bool $enabled,bool $demo): string {
        if(!$campaign->enabled)return 'Disabled';
        if(!$campaign->brand?->enabled)return 'Brand disabled';
        $today=now('UTC')->toDateString();
        if($campaign->starts_on>$today)return 'Scheduled';
        if($campaign->ends_on<$today)return 'Ended';
        if(!self::ready($campaign))return 'Creative unavailable';
        if(!$master||!$enabled||$demo)return 'Delivery paused';
        return 'Eligible';
    }
}
