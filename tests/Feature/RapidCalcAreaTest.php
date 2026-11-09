<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcAreaTest extends TestCase {
 use RefreshDatabase;
 public function test_install_is_draft_and_preserves_edits(): void {
  $this->artisan('rapidcalc:install-area')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','area-calculator')->firstOrFail();$this->assertFalse($page->published);
  $page->update(['title'=>'My area page']);$this->artisan('rapidcalc:install-area',['--publish'=>true])->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',1);$page->refresh();$this->assertSame('My area page',$page->title);$this->assertFalse($page->published);
 }
 public function test_published_area_renders_conditional_inputs_and_visual_assets(): void {
  $this->artisan('rapidcalc:install-area',['--publish'=>true])->assertExitCode(0);
  $page=RapidCalcPage::where('slug','area-calculator')->firstOrFail();
  $this->get(RapidCalcUrl::path('utility',$page->slug))->assertOk()->assertSee('data-engine="area"',false)
   ->assertSee('calc-shape',false)->assertSee('calc-measurement',false)->assertSee('data-second-name="measurement"',false)
   ->assertSee('assets/js/visuals/area-visual.js',false)->assertSee('assets/css/rapidcalc-area.css',false)->assertSee('Area formulas');
  $this->get('/')->assertOk()->assertSee(RapidCalcUrl::page($page),false);
 }
 public function test_draft_is_private_and_not_in_sitemap(): void {
  $this->artisan('rapidcalc:install-area')->assertExitCode(0);
  $this->get(RapidCalcUrl::path('utility','area-calculator'))->assertNotFound();config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/area-calculator/',false);
 }
 public function test_different_engine_at_same_slug_is_preserved(): void {
  $p=new RapidCalcPage;$p->forceFill(['slug'=>'area-calculator','category'=>'utility','engine'=>'percentage','title'=>'Existing','description'=>'Existing.','seo_title'=>'Existing','seo_description'=>'Existing.','sections'=>[],'published'=>false])->save();
  $this->artisan('rapidcalc:install-area',['--publish'=>true])->assertExitCode(1);
  $this->assertDatabaseHas('rapidcalc_pages',['id'=>$p->id,'title'=>'Existing','engine'=>'percentage','published'=>false]);
 }
}
