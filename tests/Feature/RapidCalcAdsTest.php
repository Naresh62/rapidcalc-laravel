<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
class RapidCalcAdsTest extends TestCase {
 use RefreshDatabase;
 private function admin(): User {$u=User::factory()->create();$u->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();return $u;}
 private function data(): array {return ['name'=>'After tool','placement'=>'calculator_after','provider'=>'banner','enabled'=>1,'devices'=>'both','image_url'=>'https://example.com/banner.png','target_url'=>'https://example.com/offer','mobile_height'=>250,'desktop_height'=>280];}
 public function test_ads_admin_is_protected(): void {$this->get('/admin/ads')->assertRedirect('/admin/login');$this->actingAs(User::factory()->create())->post('/admin/ads',$this->data())->assertForbidden();$this->assertDatabaseCount('ads',0);}
 public function test_admin_can_add_edit_remove_with_stale_protection(): void {$this->actingAs($this->admin())->post('/admin/ads',$this->data())->assertSessionHasNoErrors();$ad=RapidCalcAd::firstOrFail();$version=$ad->getRawOriginal('updated_at');$this->put('/admin/ads/'.$ad->id,[...$this->data(),'name'=>'Updated unit','updated_at'=>$version])->assertSessionHasNoErrors();$this->put('/admin/ads/'.$ad->id,[...$this->data(),'name'=>'Stale','updated_at'=>$version])->assertSessionHasErrors('conflict');$this->assertSame('Updated unit',$ad->fresh()->name);$this->delete('/admin/ads/'.$ad->id,['updated_at'=>$ad->fresh()->getRawOriginal('updated_at')])->assertSessionHasNoErrors();$this->assertDatabaseCount('ads',0);}
 public function test_off_settings_or_unit_emit_no_slot(): void {RapidCalcAd::create($this->data());$this->get('/')->assertDontSee('data-rc-ad',false);RapidCalcAdSetting::findOrFail(1)->update(['enabled'=>true]);RapidCalcAd::query()->update(['enabled'=>false]);$this->get('/')->assertDontSee('data-rc-ad',false);}
 public function test_active_home_banner_emits_reserved_slot_and_label(): void {RapidCalcAdSetting::findOrFail(1)->update(['enabled'=>true]);RapidCalcAd::create([...$this->data(),'placement'=>'home_after']);$this->get('/')->assertOk()->assertSee('data-rc-ad',false)->assertSee('Advertisements')->assertSee('--rc-ad-mobile:250px',false);$this->actingAs($this->admin())->get('/')->assertDontSee('data-rc-ad',false);}
 public function test_invalid_urls_provider_and_duplicate_placement_rejected(): void {$this->actingAs($this->admin());$this->postJson('/admin/ads',[...$this->data(),'target_url'=>'javascript:alert(1)'])->assertUnprocessable();$this->postJson('/admin/ads',[...$this->data(),'provider'=>'unknown'])->assertUnprocessable();$this->post('/admin/ads',$this->data())->assertSessionHasNoErrors();$this->post('/admin/ads',$this->data())->assertSessionHasErrors('placement');}
 public function test_custom_code_is_escaped_in_admin_and_provider_mode_requires_acknowledgment(): void {$this->actingAs($this->admin());$this->post('/admin/ads',[...$this->data(),'provider'=>'custom','code'=>'<script>alert(1)</script>'])->assertSessionHasNoErrors();$ad=RapidCalcAd::firstOrFail();$this->get('/admin/ads/'.$ad->id.'/edit')->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;',false)->assertDontSee('<script>alert(1)</script>',false);$settings=RapidCalcAdSetting::findOrFail(1);$this->post('/admin/ads/settings',['enabled'=>1,'consent_mode'=>'provider','updated_at'=>$settings->getRawOriginal('updated_at')])->assertSessionHasErrors('consent_ready');}
}
