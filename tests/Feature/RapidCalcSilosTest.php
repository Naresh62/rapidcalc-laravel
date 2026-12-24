<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcSilos;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcSilosTest extends TestCase {
 use RefreshDatabase;
 private function page(string $slug='ratio-calculator',string $engine='ratio',string $category='utility',bool $published=true): RapidCalcPage {$p=new RapidCalcPage;$p->forceFill(['slug'=>$slug,'engine'=>$engine,'category'=>$category,'title'=>ucwords(str_replace('-',' ',$slug)),'description'=>'A useful calculator with explained steps.','seo_title'=>'Calculator | RapidCalc','seo_description'=>'Calculate and understand the result.','sections'=>[['heading'=>'Method','body'=>'Enter the known values.']],'published'=>$published])->save();return $p;}
 public function test_math_hub_uses_published_records_and_root_urls(): void {$live=$this->page();$this->page('private-draft','ratio','math',false);$this->get('/math/')->assertOk()->assertSee('Math Calculators')->assertSee(RapidCalcUrl::page($live),false)->assertDontSee('Private Draft')->assertDontSee('/math/ratio-calculator/',false);$this->assertSame('/ratio-calculator/',RapidCalcUrl::path('math','ratio-calculator'));}
 public function test_calculator_breadcrumb_and_related_links_remain_canonical(): void {$this->page();$this->page('ratio-helper');$this->get('/ratio-calculator/')->assertOk()->assertSee('BreadcrumbList')->assertSee(RapidCalcSilos::url('math'),false)->assertSee('Related calculators')->assertSee(RapidCalcUrl::for('utility','ratio-helper'),false);}
 public function test_legacy_redirect_does_not_form_a_chain(): void {$this->page();$this->get('/math/ratio-calculator/?x=1')->assertStatus(301)->assertRedirect(RapidCalcUrl::for('utility','ratio-calculator').'?x=1');$this->get('/ratio-calculator/?x=1')->assertOk();}
 public function test_empty_categories_are_404_and_excluded_from_sitemap(): void {config(['rapidcalc_admin.indexable'=>true]);$this->page();$this->get('/health/')->assertNotFound();$this->get('/sitemap.xml')->assertOk()->assertSee('<loc>'.e(RapidCalcSilos::url('math')).'</loc>',false)->assertDontSee('<loc>'.e(RapidCalcSilos::url('health')).'</loc>',false);}
 public function test_utility_geometry_is_grouped_with_math_and_dates_with_everyday(): void {$this->assertSame('math',RapidCalcSilos::category(['engine'=>'area','category'=>'utility']));$this->assertSame('math',RapidCalcSilos::category(['engine'=>'grade','category'=>'utility']));$this->assertSame('everyday',RapidCalcSilos::category(['engine'=>'age','category'=>'utility']));$this->assertContains('everyday',RapidCalcUrl::reserved());}
 public function test_hub_titles_are_escaped_and_check_detects_slug_collisions(): void {$p=$this->page();$p->forceFill(['title'=>'<script>hub-title</script>'])->save();$this->get('/math/')->assertOk()->assertSee('&lt;script&gt;hub-title&lt;/script&gt;',false)->assertDontSee('<script>hub-title</script>',false);$this->artisan('rapidcalc:silos-check')->assertSuccessful();$this->page('everyday');$this->artisan('rapidcalc:silos-check')->assertFailed();}
}
