<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcSilos;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcCategoryMenuTest extends TestCase {
 use RefreshDatabase;
 private function page(string $title,string $slug,bool $published): RapidCalcPage {$p=new RapidCalcPage;$p->forceFill(['title'=>$title,'slug'=>$slug,'category'=>'math','engine'=>'ratio','description'=>'Simplify ratios.','seo_title'=>$title,'seo_description'=>'Compare quantities.','sections'=>[['heading'=>'Method','body'=>'Divide both terms.']],'published'=>$published])->save();return $p;}
 private function menuPayload(string $html): array {
  $this->assertSame(1,preg_match('~<script type="application/json" id="rc-menu-data">(.*?)</script>~s',$html,$m));
  return json_decode($m[1],true,512,JSON_THROW_ON_ERROR);
 }
 public function test_category_menu_exposes_published_only_and_preserves_canonical_link(): void {
  $live=$this->page('Menu Public Tool','menu-public',true);
  $this->page('Private Menu Draft','private-menu-draft',false);
  $html=$this->get('/')->assertOk()->assertSee('Menu Public Tool')->assertSee(e(RapidCalcUrl::page($live)),false)->assertDontSee('Private Menu Draft')->assertDontSee('/private-menu-draft/')->getContent();
  $this->assertContains(['Menu Public Tool',RapidCalcUrl::page($live)],$this->menuPayload($html)['math']);
  $this->assertStringNotContainsString('data-menu-calculator',$html,'Menu rows should not become DOM nodes before interaction.');
  $this->assertStringContainsString('href="'.e(RapidCalcSilos::url('math')).'"',$html);
  $this->get(RapidCalcSilos::url('math'))->assertOk()->assertSee(e(RapidCalcUrl::page($live)),false)->assertDontSee('Private Menu Draft');
 }
 public function test_category_link_titles_are_escaped(): void {
  $title='</script><script>menu-title</script>';
  $page=$this->page($title,'escaped-menu',true);
  $html=$this->get('/')->assertOk()->assertDontSee($title,false)->getContent();
  $this->assertContains([$title,RapidCalcUrl::page($page)],$this->menuPayload($html)['math']);
  $this->assertStringNotContainsString('<script>menu-title</script>',$html);
 }
}
