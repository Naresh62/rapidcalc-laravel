<?php
namespace Tests\Feature;
use App\Models\CalculatorGroveBrand as Brand;
use App\Models\CalculatorGroveCampaign as Campaign;
use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
use App\Models\RapidCalcPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

final class CalculatorGroveMonetizationTest extends TestCase {
    use RefreshDatabase;
    private function user(string $role='owner'): User {
        $user=User::factory()->create();
        $user->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>$role])->save();
        return $user;
    }
    private function brand(): Brand {
        return Brand::create(['name'=>'Test Partner','enabled'=>true,'contact_email'=>'private@example.com']);
    }
    private function data(Brand $brand,array $extra=[]): array {
        return [...[
            'brand_id'=>$brand->id,'name'=>'Campaign','headline'=>'Partner offer','cta'=>'Learn more','target_url'=>'https://example.com/offer',
            'creative_type'=>'card','placements'=>['home_after'],'scope_type'=>'all','devices'=>'both',
            'starts_on'=>now('UTC')->subDay()->toDateString(),'ends_on'=>now('UTC')->addDay()->toDateString(),
            'priority'=>10,'enabled'=>true,
        ],...$extra];
    }
    private function live(): void {
        $setting=RapidCalcAdSetting::findOrFail(1);
        $setting->forceFill(['enabled'=>true,'sponsorships_enabled'=>true])->save();
    }
    public function test_owner_only_and_new_campaigns_delivery_is_off_by_default(): void {
        $this->assertFalse((bool)RapidCalcAdSetting::findOrFail(1)->sponsorships_enabled);
        $this->get('/admin/ads/partnerships')->assertRedirect('/admin/login');
        $this->actingAs($this->user('blog_editor'))->get('/admin/ads/partnerships')->assertForbidden();
        $this->post('/admin/ads/partnerships/brands',['name'=>'Denied'])->assertForbidden();
        $this->actingAs($this->user())->get('/admin/ads/partnerships')->assertOk()->assertSee('Brand partnerships');
        $this->get('/admin/ads')->assertOk()->assertSee('Placement inventory')->assertSee('Brand partnerships');
        $this->post('/admin/ads/partnerships/brands',['name'=>'Draft Brand','website'=>'https://example.com'])->assertSessionHasNoErrors();
        $brand=Brand::where('name','Draft Brand')->firstOrFail();
        $this->assertFalse($brand->enabled);
        $this->post('/admin/ads/partnerships/campaigns',$this->data($brand,['enabled'=>false]))->assertSessionHasNoErrors();
        $this->assertFalse(Campaign::firstOrFail()->enabled);
    }
    public function test_priority_schedule_private_contact_and_network_fallback(): void {
        $brand=$this->brand();
        $this->live();
        RapidCalcAd::create(['name'=>'Fallback','placement'=>'home_after','provider'=>'banner','enabled'=>true,'devices'=>'both','image_url'=>'https://example.com/fallback.png','target_url'=>'https://example.com/fallback','mobile_height'=>100,'desktop_height'=>90]);
        Campaign::create($this->data($brand,['headline'=>'Lower priority','priority'=>1]));
        $selected=Campaign::create($this->data($brand,['headline'=>'Winning campaign','priority'=>20]));
        Campaign::create($this->data($brand,['headline'=>'Future campaign','priority'=>90,'starts_on'=>now('UTC')->addDay()->toDateString(),'ends_on'=>now('UTC')->addDays(7)->toDateString()]));
        $html=$this->get('/')->assertOk()->assertSee('Winning campaign')->assertSee('Test Partner')->assertSee('rel="sponsored noopener noreferrer"',false)->assertDontSee('private@example.com')->assertDontSee('Lower priority')->assertDontSee('Future campaign')->assertDontSee('data-rc-ad',false)->assertSee('calculatorgrove-sponsor-v166.css',false)->getContent();
        $this->assertSame(1,substr_count($html,'data-cg-sponsorship="home_after"'));
        $this->actingAs($this->user())->get('/')->assertDontSee('data-cg-sponsorship=',false);
        Auth::logout();
        $brand->update(['enabled'=>false]);
        $this->get('/')->assertOk()->assertDontSee('data-cg-sponsorship=',false)->assertSee('data-rc-ad',false);
        RapidCalcAdSetting::findOrFail(1)->update(['enabled'=>false]);
        $this->get('/')->assertOk()->assertDontSee('data-rc-ad',false)->assertDontSee('calculatorgrove-sponsor-v166.css',false);
    }
    public function test_home_top_placement_renders_before_hero_and_respects_master_switch(): void {
        $brand=$this->brand();
        $this->live();
        $owner=$this->user();
        $this->actingAs($owner)->get('/admin/ads')->assertOk()->assertSee('Homepage — below header (top banner)');
        $this->post('/admin/ads/partnerships/campaigns',$this->data($brand,['headline'=>'Top sponsor V168','placements'=>['home_top'],'enabled'=>false]))->assertSessionHasNoErrors();
        $campaign=Campaign::where('headline','Top sponsor V168')->firstOrFail();
        Auth::logout();
        RapidCalcAd::create(['name'=>'Top fallback V168','placement'=>'home_top','provider'=>'banner','enabled'=>true,'devices'=>'both','image_url'=>'https://example.com/header-v168.png','target_url'=>'https://example.com/top','mobile_height'=>100,'desktop_height'=>90]);
        $html=$this->get('/')->assertOk()->assertSee('https://example.com/header-v168.png',false)->assertSee('assets/js/rapidcalc-ads.js',false)->getContent();
        $adPosition=strpos($html,'https://example.com/header-v168.png');
        $heroPosition=strpos($html,'class="home-hero"');
        $this->assertNotFalse($adPosition);
        $this->assertNotFalse($heroPosition);
        $this->assertLessThan($heroPosition,$adPosition);
        $this->assertSame(1,substr_count($html,'https://example.com/header-v168.png'));
        $this->get('/guides')->assertOk()->assertDontSee('header-v168.png',false);
        $campaign->update(['enabled'=>true]);
        $this->get('/')->assertOk()->assertSee('data-cg-sponsorship="home_top"',false)->assertSee('Top sponsor V168')->assertDontSee('header-v168.png',false)->assertSee('calculatorgrove-sponsor-v166.css',false);
        $this->actingAs($owner)->get('/')->assertOk()->assertDontSee('Top sponsor V168')->assertDontSee('header-v168.png',false);
        Auth::logout();
        RapidCalcAdSetting::findOrFail(1)->update(['enabled'=>false]);
        $this->get('/')->assertOk()->assertDontSee('Top sponsor V168')->assertDontSee('header-v168.png',false);
    }

    public function test_scope_validation_and_category_targeting(): void {
        $page=RapidCalcPage::forceCreate(['slug'=>'loan-calculator','public_path'=>'/loan-calculator/','category'=>'finance','engine'=>'loan','title'=>'Loan Calculator','description'=>'Borrowing','seo_title'=>'Loan Calculator','seo_description'=>'Borrowing','sections'=>[],'published'=>true]);
        $brand=$this->brand();$this->live();
        $this->actingAs($this->user())->post('/admin/ads/partnerships/campaigns',$this->data($brand,['scope_type'=>'calculator','scope_value'=>'missing','placements'=>['calculator_after']]))->assertSessionHasErrors('scope_value');
        $this->post('/admin/ads/partnerships/campaigns',$this->data($brand,['scope_type'=>'category','scope_value'=>'finance','placements'=>['home_after']]))->assertSessionHasErrors('placements');
        $this->post('/admin/ads/partnerships/campaigns',$this->data($brand,['target_url'=>'javascript:alert(1)']))->assertSessionHasErrors('target_url');
        $this->post('/admin/ads/partnerships/campaigns',$this->data($brand,['scope_type'=>'category','scope_value'=>'finance','placements'=>['category_content','calculator_after']]))->assertSessionHasNoErrors();
        Auth::logout();
        $this->get('/')->assertDontSee('data-cg-sponsorship=',false);
        $this->get('/finance/')->assertOk()->assertSee('data-cg-sponsorship="category_content"',false);
        $this->get('/loan-calculator/')->assertOk()->assertSee('data-cg-sponsorship="calculator_after"',false);
    }
    public function test_settings_and_campaign_stale_revision_are_rejected(): void {
        $brand=$this->brand();$campaign=Campaign::create($this->data($brand));$owner=$this->user();
        $this->actingAs($owner);
        $url='/admin/ads/partnerships/campaigns/'.$campaign->id;
        $this->put($url,$this->data($brand,['revision'=>1,'headline'=>'Edited']))->assertSessionHasNoErrors();
        $this->put($url,$this->data($brand,['revision'=>1,'headline'=>'Stale']))->assertSessionHasErrors('conflict');
        $this->assertSame('Edited',$campaign->fresh()->headline);
        $settings=RapidCalcAdSetting::findOrFail(1);
        $this->post('/admin/ads/partnerships/settings',['enabled'=>1,'updated_at'=>$settings->getRawOriginal('updated_at')])->assertSessionHasNoErrors();
        $this->post('/admin/ads/partnerships/settings',['enabled'=>0,'updated_at'=>$settings->getRawOriginal('updated_at')])->assertSessionHasErrors('conflict');
        $this->assertTrue((bool)$settings->fresh()->sponsorships_enabled);
    }
    public function test_image_campaign_requires_alt_and_real_upload(): void {
        $brand=$this->brand();
        $this->actingAs($this->user())->post('/admin/ads/partnerships/campaigns',$this->data($brand,['creative_type'=>'image']))->assertSessionHasErrors('image_alt');
        $this->post('/admin/ads/partnerships/campaigns',$this->data($brand,['creative_type'=>'image','image_alt'=>'Banner']))->assertSessionHasErrors('desktop_upload');
        $this->assertDatabaseCount('calculatorgrove_campaigns',0);
    }

    public function test_upload_reencodes_raster_only_when_gd_is_available(): void {
        if(!function_exists('imagewebp')||!function_exists('imagecreatetruecolor')||!function_exists('imagejpeg')||!function_exists('imagepng'))$this->markTestSkipped('GD WebP is unavailable.');
        $brand=$this->brand();$this->actingAs($this->user());
        $temporary=sys_get_temp_dir().'/cg-v166-test-'.bin2hex(random_bytes(10));
        mkdir($temporary,0700,true);
        $original=public_path();app()->usePublicPath($temporary);
        try{
            $data=$this->data($brand,['creative_type'=>'image','image_alt'=>'Sample banner']);
            $this->post('/admin/ads/partnerships/campaigns',[...$data,'desktop_upload'=>\Illuminate\Http\UploadedFile::fake()->createWithContent('bad.png','<svg onload="alert(1)"/>')])->assertSessionHasErrors('desktop_upload');
            $this->post('/admin/ads/partnerships/campaigns',[...$data,'desktop_upload'=>\Illuminate\Http\UploadedFile::fake()->image('desktop.jpg',970,90),'mobile_upload'=>\Illuminate\Http\UploadedFile::fake()->image('mobile.png',320,100)])->assertSessionHasNoErrors();
            $campaign=Campaign::firstOrFail();
            $this->assertTrue(\App\Support\CalculatorGroveSponsorImages::validPath($campaign->desktop_image));
            $this->assertTrue(\App\Support\CalculatorGroveSponsorImages::validPath($campaign->mobile_image));
            $this->assertSame(IMAGETYPE_WEBP,getimagesize(public_path($campaign->desktop_image))[2]);
            $this->assertSame(970,(int)$campaign->desktop_width);
            $this->assertSame(320,(int)$campaign->mobile_width);
        }finally{
            app()->usePublicPath($original);
            \Illuminate\Support\Facades\File::deleteDirectory($temporary);
        }
    }
}
