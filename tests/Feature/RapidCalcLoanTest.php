<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcLoanTest extends TestCase {
 use RefreshDatabase;
 public function test_install_is_draft_and_preserves_edits(): void {
  $this->artisan('rapidcalc:install-loan')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','loan-calculator')->firstOrFail();$this->assertFalse($page->published);
  $page->update(['title'=>'My loan page']);$this->artisan('rapidcalc:install-loan',['--publish'=>true])->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',1);$page->refresh();$this->assertSame('My loan page',$page->title);$this->assertFalse($page->published);
 }
 public function test_published_loan_renders_conditional_inputs_and_visual_assets(): void {
  $this->artisan('rapidcalc:install-loan',['--publish'=>true])->assertExitCode(0);
  $page=RapidCalcPage::where('slug','loan-calculator')->firstOrFail();
  $this->get(RapidCalcUrl::path('finance',$page->slug))->assertOk()->assertSee('data-engine="loan"',false)
   ->assertSee('calc-principal',false)->assertSee('calc-rate',false)->assertSee('calc-term',false)->assertSee('calc-first_payment',false)->assertSee('data-currency-mode="global"',false)
   ->assertSee('assets/js/visuals/loan-visual.js',false)->assertSee('assets/css/rapidcalc-loan.css',false)->assertSee('Loan payment formula');
  $this->get('/')->assertOk()->assertSee(RapidCalcUrl::page($page),false);
 }
 public function test_draft_is_private_and_not_in_sitemap(): void {
  $this->artisan('rapidcalc:install-loan')->assertExitCode(0);
  $this->get(RapidCalcUrl::path('finance','loan-calculator'))->assertNotFound();config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/loan-calculator/',false);
 }
 public function test_different_engine_at_same_slug_is_preserved(): void {
  $p=new RapidCalcPage;$p->forceFill(['slug'=>'loan-calculator','category'=>'finance','engine'=>'percentage','title'=>'Existing','description'=>'Existing.','seo_title'=>'Existing','seo_description'=>'Existing.','sections'=>[],'published'=>false])->save();
  $this->artisan('rapidcalc:install-loan',['--publish'=>true])->assertExitCode(1);
  $this->assertDatabaseHas('rapidcalc_pages',['id'=>$p->id,'title'=>'Existing','engine'=>'percentage','published'=>false]);
 }
}
