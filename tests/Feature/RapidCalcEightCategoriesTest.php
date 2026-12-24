<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcSilos;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcEightCategoriesTest extends TestCase {
 use RefreshDatabase;
 public function test_eight_categories_and_legacy_engine_mapping(): void {
  foreach(['finance','math','everyday','health','construction','converters','science','sports'] as $key)$this->assertArrayHasKey($key,RapidCalcSilos::CATEGORIES);
  $this->assertSame('Health & Fitness',RapidCalcSilos::CATEGORIES['health']['label']);
  foreach(['concrete-volume'=>'construction','length-converter'=>'converters','weight-converter'=>'converters','temperature'=>'converters','density'=>'science','pace'=>'sports'] as $engine=>$category){$this->assertSame($category,RapidCalcSilos::category(['engine'=>$engine,'category'=>'utility']));$this->assertContains($category,RapidCalcUrl::reserved());}
 }
 private function page(): RapidCalcPage {return RapidCalcPage::forceCreate(['slug'=>'concrete-calculator','engine'=>'concrete-volume','category'=>'math','title'=>'Edited concrete title','description'=>'Edited description','seo_title'=>'Category test','seo_description'=>'Category test description.','public_path'=>'/concrete-calculator/','published'=>false,'sections'=>[['heading'=>'Custom heading','body'=>'Keep this content.']]]);}
 public function test_dry_run_and_real_category_move_preserve_all_other_fields(): void {
  $p=$this->page();$p->refresh();$before=$p->getAttributes();
  $this->artisan('rapidcalc:install-eight-categories',['--dry-run'=>true])->assertSuccessful();$this->assertSame('math',$p->fresh()->category);
  $this->artisan('rapidcalc:install-eight-categories')->assertSuccessful();$p->refresh();$after=$p->getAttributes();$this->assertSame('construction',$after['category']);unset($before['category'],$after['category']);ksort($before);ksort($after);$this->assertSame($before,$after);
  $this->artisan('rapidcalc:install-eight-categories')->assertSuccessful();$this->assertSame('/concrete-calculator/',RapidCalcUrl::path('construction','concrete-calculator'));
 }
 public function test_reserved_category_slug_collision_prevents_category_moves(): void {
  $p=$this->page();RapidCalcPage::forceCreate(['slug'=>'science','engine'=>'ratio','category'=>'math','title'=>'Existing slug','description'=>'Existing page','seo_title'=>'Existing category page','seo_description'=>'Existing category description.','public_path'=>'/science/','published'=>false,'sections'=>[]]);
  $this->artisan('rapidcalc:install-eight-categories')->assertFailed();$this->assertSame('math',$p->fresh()->category);
 }
}
