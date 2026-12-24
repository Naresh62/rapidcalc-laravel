<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\RapidCalcAdSetting;
use App\Support\RapidCalcDemoAds190;
final class RapidCalcDemoAdsAdmin190Test extends TestCase
{
    use RefreshDatabase;
    private string $demoDir;
    protected function setUp():void
    {
        parent::setUp();$this->demoDir=sys_get_temp_dir().'/rc-demo190-'.bin2hex(random_bytes(8));
        mkdir($this->demoDir,0700,true);
        config(['rapidcalc_demo_ads190.flag_path'=>$this->demoDir.'/demo.enabled']);
    }
    protected function tearDown():void
    {
        foreach(new \FilesystemIterator($this->demoDir,\FilesystemIterator::SKIP_DOTS) as $file)unlink($file->getPathname());
        rmdir($this->demoDir);parent::tearDown();
    }
    private function admin():User
    {
        $user=User::factory()->create();$user->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();return $user;
    }
    private function payload(bool $enabled):array
    {
        return ['enabled'=>$enabled?'1':'0','version'=>RapidCalcDemoAds190::snapshot()['version']];
    }
    public function test_only_admin_can_toggle_demo():void
    {
        $data=$this->payload(true);
        $this->post('/admin/ads/demo-preview',$data)->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->post('/admin/ads/demo-preview',$data)->assertForbidden();
        $this->assertFalse(RapidCalcDemoAds190::enabled());
    }
    public function test_admin_toggle_changes_public_demo_without_touching_saved_units():void
    {
        $settings=RapidCalcAdSetting::findOrFail(1)->getAttributes();
        $this->actingAs($this->admin())->get('/admin/ads')->assertOk()->assertSee('Save demo mode')->assertSee('name="version"',false);
        $this->post('/admin/ads/demo-preview',$this->payload(true))->assertRedirect(route('rapidcalc.admin.ads.index'))->assertSessionHasNoErrors();
        $this->assertTrue(RapidCalcDemoAds190::enabled());
        $html=$this->get('/')->assertOk()->getContent();$this->assertSame(2,substr_count($html,'data-rc-demo-ad189='));
        $this->post('/admin/ads/demo-preview',$this->payload(false))->assertSessionHasNoErrors();
        $this->assertFalse(RapidCalcDemoAds190::enabled());
        $this->get('/')->assertDontSee('data-rc-demo-ad189=',false);
        $this->assertSame($settings,RapidCalcAdSetting::findOrFail(1)->getAttributes());
        $this->assertDatabaseCount('ads',0);
    }
    public function test_stale_and_invalid_requests_do_not_change_mode():void
    {
        $this->actingAs($this->admin());$old=$this->payload(true);
        $this->post('/admin/ads/demo-preview',$old)->assertSessionHasNoErrors();
        $this->post('/admin/ads/demo-preview',['enabled'=>'0','version'=>$old['version']])->assertSessionHasErrors('demo');
        $this->assertTrue(RapidCalcDemoAds190::enabled());
        $this->post('/admin/ads/demo-preview',['enabled'=>'invalid','version'=>RapidCalcDemoAds190::snapshot()['version']])->assertSessionHasErrors('enabled');
        $this->post('/admin/ads/demo-preview',['enabled'=>'0'])->assertSessionHasErrors('version');
        $this->assertTrue(RapidCalcDemoAds190::enabled());
    }
    public function test_flag_overrides_stale_config_values():void
    {
        config(['rapidcalc_demo_ads189.enabled'=>true]);
        $this->assertFalse(RapidCalcDemoAds190::enabled());
        RapidCalcDemoAds190::setEnabled(true,RapidCalcDemoAds190::snapshot()['version']);
        config(['rapidcalc_demo_ads189.enabled'=>false]);
        $this->assertTrue(RapidCalcDemoAds190::enabled());
        RapidCalcDemoAds190::setEnabled(false,RapidCalcDemoAds190::snapshot()['version']);
        $this->assertFalse(RapidCalcDemoAds190::enabled());
    }
}
