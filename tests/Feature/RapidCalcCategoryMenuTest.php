<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcCategoryMenuTest extends TestCase {
 use RefreshDatabase;
 private function page(string $title,string $slug,bool $published): RapidCalcPage {$p=new RapidCalcPage;$p->forceFill(['title'=>$title,'slug'=>$slug,'category'=>'math','engine'=>'ratio','description'=>'Simplify ratios.','seo_title'=>$title,'seo_description'=>'Compare quantities.','sections'=>[['heading'=>'Method','body'=>'Divide both terms.']],'published'=>$published])->save();return $p;}
 public function test_category_menu_exposes_published_only_and_preserves_canonical_link(): void {$live=$this->page('Menu Public Tool','menu-public',true);$this->page('Private Menu Draft','private-menu-draft',false);$this->get('/')->assertOk()->assertSee('data-menu-calculator',false)->assertSee('Menu Public Tool')->assertSee(e(\App\Support\RapidCalcUrl::page($live)),false)->assertDontSee('Private Menu Draft')->assertDontSee('/private-menu-draft/');}
 public function test_category_link_titles_are_escaped(): void {$this->page('<script>menu-title</script>','escaped-menu',true);$this->get('/')->assertOk()->assertSee('&lt;script&gt;menu-title&lt;/script&gt;',false)->assertDontSee('<script>menu-title</script>',false);}
}
