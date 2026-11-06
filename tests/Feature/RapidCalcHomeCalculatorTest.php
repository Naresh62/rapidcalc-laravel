<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcPage;
class RapidCalcHomeCalculatorTest extends TestCase {
 use RefreshDatabase;
 public function test_home_calculator_renders_with_scientific_controls_and_session_history(): void {
  $this->get('/')->assertOk()->assertSee('id="home-calculator"',false)->assertSee('id="hc-scientific" hidden',false)->assertSee('data-hc-key="sqrt"',false)->assertSee('id="hc-history"',false)->assertSee('History stays in this page session')->assertSee('id="home-search"',false);
 }
 public function test_shortcuts_keep_draft_calculators_hidden(): void {
  foreach([true,false] as $published){$p=new RapidCalcPage;$p->forceFill(['slug'=>$published?'public-tool':'draft-tool','public_path'=>$published?'/utility/public-tool/':'/utility/draft-tool/','category'=>'utility','engine'=>'percentage','title'=>$published?'Public percentage tool':'Hidden percentage tool','description'=>'A percentage tool.','seo_title'=>'Tool','seo_description'=>'A useful calculator.','sections'=>[['heading'=>'Formula','body'=>'P / 100 * N']],'published'=>$published])->save();}
  $this->get('/')->assertOk()->assertSee('/utility/public-tool/',false)->assertDontSee('/utility/draft-tool/',false)->assertDontSee('Hidden percentage tool');
 }
}
