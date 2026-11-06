<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcPage;
use App\Models\RapidCalcGuide;
class RapidCalcHomeTest extends TestCase {
 use RefreshDatabase;
 private function page(string $slug,bool $published): RapidCalcPage {
  $p=new RapidCalcPage;$p->forceFill(['slug'=>$slug,'public_path'=>'/utility/'.$slug.'/','category'=>'utility','engine'=>'percentage','title'=>$published?'Visible calculator':'Hidden draft calculator','description'=>'Find a percentage of a number.','seo_title'=>'Percentage tool','seo_description'=>'A percentage tool.','sections'=>[['heading'=>'Formula','body'=>'P / 100 * N']],'published'=>$published])->save();return $p;
 }
 public function test_home_only_links_published_calculators_and_guides(): void {
  $page=$this->page('visible-percentage',true);$this->page('hidden-percentage',false);
  foreach([true,false] as $published){$g=new RapidCalcGuide;$g->forceFill(['slug'=>$published?'public-guide':'draft-guide','title'=>$published?'Published guide title':'Secret draft article','excerpt'=>'A practical explanation.','seo_title'=>'Guide title','seo_description'=>'Guide summary','sections'=>[['heading'=>'Method','body'=>'A worked example.']],'published'=>$published,'published_at'=>$published?now():null])->save();}
  $this->get('/')->assertOk()->assertSee('Visible calculator')->assertSee('/utility/visible-percentage/',false)->assertSee('Published guide title')->assertSee('/guides/public-guide/',false)->assertDontSee('Hidden draft calculator')->assertDontSee('/utility/hidden-percentage/',false)->assertDontSee('Secret draft article')->assertSee('data-home-tool',false);
 }
 public function test_empty_home_renders_without_broken_featured_links(): void {
  $this->get('/')->assertOk()->assertSee('More tools are on the way.')->assertSee('New guides will appear here as they are published.')->assertDontSee('/utility/ratio-calculator/',false);
 }
}
