<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcPage;
final class RapidCalcDemoAds189Test extends TestCase
{
    use RefreshDatabase;
    private function loan():void
    {
        RapidCalcPage::forceCreate([
            'slug'=>'loan-calculator','title'=>'Loan Calculator','description'=>'Compare loan payments.',
            'seo_title'=>'Loan Calculator | RapidCalc','seo_description'=>'Estimate loan payments.',
            'category'=>'finance','engine'=>'loan','published'=>true,'public_path'=>'/loan-calculator/','sections'=>[],
        ]);
    }
    public function test_demo_is_present_twice_on_public_page_types_without_managed_ad_loader():void
    {
        $this->loan();config(['rapidcalc_demo_ads189.enabled'=>true]);
        foreach(['/','/loan-calculator/','/finance/',route('rapidcalc.guides.index',[],false),'/contact-us'] as $path){
            $html=$this->get($path)->assertOk()->getContent();
            $this->assertSame(2,substr_count($html,'data-rc-demo-ad189='),$path);
            $this->assertStringContainsString('Sample ad space',$html);
            $this->assertStringNotContainsString('assets/js/rapidcalc-ads.js',$html);
            $this->assertStringNotContainsString('data-rc-ad ',$html);
            $this->assertStringNotContainsString('adsbygoogle',$html);
        }
    }
    public function test_disabled_demo_has_no_boxes_or_demo_css():void
    {
        config(['rapidcalc_demo_ads189.enabled'=>false]);
        $html=$this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('data-rc-demo-ad189=',$html);
        $this->assertStringNotContainsString('assets/css/rapidcalc-demo-ads189.css',$html);
    }
    public function test_admin_login_has_no_demo_boxes():void
    {
        config(['rapidcalc_demo_ads189.enabled'=>true]);
        $this->get('/admin/login')->assertOk()->assertDontSee('data-rc-demo-ad189=',false);
    }
}
