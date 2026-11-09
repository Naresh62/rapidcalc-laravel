<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcDateDifferenceTest extends TestCase {
 use RefreshDatabase;
 public function test_install_defaults_to_draft_and_preserves_edits(): void {
  $this->artisan('rapidcalc:install-date-difference')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','date-difference-calculator')->firstOrFail();
  $this->assertFalse($page->published);$page->update(['title'=>'My date calculator']);
  $this->artisan('rapidcalc:install-date-difference',['--publish'=>true])->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',1);$page->refresh();
  $this->assertSame('My date calculator',$page->title);$this->assertFalse($page->published);
 }
 public function test_published_calculator_renders_date_controls_and_guide(): void {
  $this->artisan('rapidcalc:install-date-difference',['--publish'=>true])->assertExitCode(0);
  $page=RapidCalcPage::where('slug','date-difference-calculator')->firstOrFail();
  $this->get(RapidCalcUrl::path('utility',$page->slug))->assertOk()
   ->assertSee('data-engine="date-difference"',false)->assertSee('calc-start_date',false)
   ->assertSee('calc-end_date',false)->assertSee('calc-end_mode',false)
   ->assertSee('type="date"',false)->assertSee('Exclude or include the end date');
  $this->get('/')->assertOk()->assertSee(RapidCalcUrl::page($page),false);
 }
 public function test_draft_is_hidden_and_not_in_sitemap(): void {
  $this->artisan('rapidcalc:install-date-difference')->assertExitCode(0);
  $this->get(RapidCalcUrl::path('utility','date-difference-calculator'))->assertNotFound();
  config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/date-difference-calculator/',false);
 }
 public function test_other_engine_using_same_slug_is_not_replaced(): void {
  $page=new RapidCalcPage;$page->forceFill(['slug'=>'date-difference-calculator','category'=>'utility','engine'=>'percentage','title'=>'Existing','description'=>'Existing calculator.','seo_title'=>'Existing','seo_description'=>'Existing.','sections'=>[],'published'=>false])->save();
  $this->artisan('rapidcalc:install-date-difference',['--publish'=>true])->assertExitCode(1);
  $this->assertDatabaseHas('rapidcalc_pages',['id'=>$page->id,'engine'=>'percentage','title'=>'Existing','published'=>false]);
 }
}
