<?php
namespace Tests\Feature;

use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

final class CalculatorGroveAdSenseHeadTest extends TestCase {
    use RefreshDatabase;
    private const CLIENT = 'ca-pub-1234567890123456';
    private const SRC = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client='.self::CLIENT;

    public function test_verification_meta_is_independent_of_delivery(): void {
        $this->get('/')->assertOk()->assertDontSee('name="google-adsense-account"',false);
        RapidCalcAdSetting::findOrFail(1)->update(['enabled'=>false,'publisher_id'=>self::CLIENT,'consent_mode'=>'event']);
        $this->get('/')->assertOk()->assertSee('name="google-adsense-account" content="'.self::CLIENT.'"',false)->assertDontSee(self::SRC,false);
    }

    public function test_head_script_requires_explicit_mode_and_indexable_public_page(): void {
        $settings=RapidCalcAdSetting::findOrFail(1);
        config(['rapidcalc_admin.indexable'=>true,'rapidcalc_demo_ads189.enabled'=>false]);
        $settings->update(['publisher_id'=>self::CLIENT,'enabled'=>true,'consent_mode'=>'event']);
        $this->get('/')->assertOk()->assertDontSee(self::SRC,false);
        $settings->update(['consent_mode'=>'provider']);
        $this->get('/')->assertOk()->assertDontSee(self::SRC,false);
        $settings->update(['consent_mode'=>'provider_head']);
        $html=$this->get('/')->assertOk()->assertSee(self::SRC,false)->getContent();
        $this->assertSame(1,substr_count($html,self::SRC));
        $this->assertStringContainsString(self::SRC,explode('</head>',$html,2)[0]);
        RapidCalcAd::create(['name'=>'Manual unit','placement'=>'home_after','provider'=>'adsense','enabled'=>true,'devices'=>'both','slot_id'=>'123456','mobile_height'=>100,'desktop_height'=>90]);
        $this->get('/')->assertOk()->assertSee('data-consent="provider"',false)->assertSee('assets/js/rapidcalc-ads.js',false);
        $this->get('/privacy-policy')->assertOk()->assertDontSee(self::SRC,false);
        config(['rapidcalc_admin.indexable'=>false]);
        $this->get('/')->assertOk()->assertDontSee(self::SRC,false)->assertSee('data-consent="event"',false);
        config(['rapidcalc_admin.indexable'=>true,'rapidcalc_demo_ads189.enabled'=>true]);
        $this->get('/')->assertOk()->assertDontSee(self::SRC,false);
        config(['rapidcalc_demo_ads189.enabled'=>false]);
        $owner=User::factory()->create();
        $owner->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();
        $this->actingAs($owner)->get('/')->assertOk()->assertDontSee(self::SRC,false);
        Auth::logout();
        $settings->update(['enabled'=>false]);
        $this->get('/')->assertOk()->assertSee('name="google-adsense-account"',false)->assertDontSee(self::SRC,false);
    }

    public function test_admin_head_mode_requires_publisher_and_cmp_confirmation(): void {
        $owner=User::factory()->create();
        $owner->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();
        $this->actingAs($owner);
        $settings=RapidCalcAdSetting::findOrFail(1);
        $data=['enabled'=>1,'publisher_id'=>self::CLIENT,'consent_mode'=>'provider_head','updated_at'=>$settings->getRawOriginal('updated_at')];
        $this->post('/admin/ads/settings',$data)->assertSessionHasErrors('consent_ready');
        $this->post('/admin/ads/settings',[...$data,'publisher_id'=>'','consent_ready'=>1])->assertSessionHasErrors('publisher_id');
        $this->post('/admin/ads/settings',[...$data,'consent_ready'=>1])->assertSessionHasNoErrors();
        $this->assertSame('provider_head',$settings->fresh()->consent_mode);
        $this->get('/admin/ads')->assertOk()->assertSee('Site-wide AdSense head script');
    }
}
