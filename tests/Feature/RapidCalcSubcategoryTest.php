<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcSilos;
class RapidCalcSubcategoryTest extends TestCase {
 use RefreshDatabase;
 private function page($slug,$published=true){return RapidCalcPage::forceCreate(['slug'=>$slug,'title'=>'Loan Calculator','description'=>'Compare borrowing payments','seo_title'=>'Loan Calculator | RapidCalc','seo_description'=>'Compare loan payments and borrowing costs.','category'=>'finance','engine'=>'loan','published'=>$published,'public_path'=>'/finance/'.$slug.'/','sections'=>[]]);}
 public function test_hub_links_root_calculator_and_has_own_canonical(){ $this->page('loan-calculator');$this->get('/finance/loans/')->assertOk()->assertSee((rtrim(url('/loan-calculator'),'/').'/'),false)->assertSee('BreadcrumbList')->assertSee(RapidCalcSilos::topicUrl('finance','loans'),false); }
 public function test_empty_unknown_and_draft_topics_are_not_public(){ $this->page('loan-calculator',false);$this->get('/finance/loans/')->assertNotFound();$this->get('/finance/unknown/')->assertNotFound(); }
 public function test_topic_mapping_is_by_engine_and_category(){ $this->assertSame('loans',RapidCalcSilos::topic(['category'=>'finance','engine'=>'loan']));$this->assertSame('statistics',RapidCalcSilos::topic(['category'=>'utility','engine'=>'weighted-average']));$this->assertNull(RapidCalcSilos::topic(['category'=>'health','engine'=>'unknown'])); }
 public function test_legacy_url_still_redirects_to_root(){ $this->page('loan-calculator');$this->get('/finance/loan-calculator/?source=test')->assertStatus(301)->assertRedirect((rtrim(url('/loan-calculator'),'/').'/').'?source=test'); }
 public function test_specific_and_fallback_icons_render_safely(){ $a=view('components.rapidcalc-tool-icon',['engine'=>'auto-loan'])->render();$b=view('components.rapidcalc-tool-icon',['engine'=>'unknown'])->render();$this->assertStringContainsString('rc-tool-icon',$a);$this->assertNotSame($a,$b);$this->assertStringNotContainsString('<script',$a); }
}
