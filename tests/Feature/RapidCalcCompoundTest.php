<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcCompoundTest extends TestCase {
 use RefreshDatabase;
 public function test_install_is_draft_and_preserves_edits(): void {
  $this->artisan('rapidcalc:install-compound-interest')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','compound-interest-calculator')->firstOrFail();$this->assertFalse($page->published);
  $page->update(['title'=>'My compound page']);$this->artisan('rapidcalc:install-compound-interest',['--publish'=>true])->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',1);$page->refresh();$this->assertSame('My compound page',$page->title);$this->assertFalse($page->published);
 }
 public function test_published_compound_renders_conditional_inputs_and_visual_assets(): void {
  $this->artisan('rapidcalc:install-compound-interest',['--publish'=>true])->assertExitCode(0);
  $page=RapidCalcPage::where('slug','compound-interest-calculator')->firstOrFail();
  $this->get(RapidCalcUrl::path('finance',$page->slug))->assertOk()->assertSee('data-engine="compound"',false)
   ->assertSee('calc-principal',false)->assertSee('calc-rate',false)->assertSee('calc-years',false)->assertSee('calc-contribution_frequency',false)
   ->assertSee('assets/js/visuals/compound-visual.js',false)->assertSee('assets/css/rapidcalc-compound.css',false)->assertSee('Compound interest formulas');
  $this->get('/')->assertOk()->assertSee(RapidCalcUrl::page($page),false);
 }
 public function test_draft_is_private_and_not_in_sitemap(): void {
  $this->artisan('rapidcalc:install-compound-interest')->assertExitCode(0);
  $this->get(RapidCalcUrl::path('finance','compound-interest-calculator'))->assertNotFound();config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/compound-interest-calculator/',false);
 }
 public function test_different_engine_at_same_slug_is_preserved(): void {
  $p=new RapidCalcPage;$p->forceFill(['slug'=>'compound-interest-calculator','category'=>'finance','engine'=>'percentage','title'=>'Existing','description'=>'Existing.','seo_title'=>'Existing','seo_description'=>'Existing.','sections'=>[],'published'=>false])->save();
  $this->artisan('rapidcalc:install-compound-interest',['--publish'=>true])->assertExitCode(1);
  $this->assertDatabaseHas('rapidcalc_pages',['id'=>$p->id,'title'=>'Existing','engine'=>'percentage','published'=>false]);
 }
}
