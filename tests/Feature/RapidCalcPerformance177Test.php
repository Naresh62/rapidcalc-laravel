<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcPage;
class RapidCalcPerformance177Test extends TestCase
{
    use RefreshDatabase;
    private function loan(): void
    {
        RapidCalcPage::forceCreate([
            'slug'=>'loan-calculator','title'=>'Loan Calculator',
            'description'=>'Compare borrowing payments.',
            'seo_title'=>'Loan Calculator | RapidCalc',
            'seo_description'=>'Estimate loan payments and borrowing costs.',
            'category'=>'finance','engine'=>'loan','published'=>true,
            'public_path'=>'/loan-calculator/','sections'=>[],
        ]);
    }
    public function test_home_does_not_download_unrelated_calculator_styles(): void
    {
        $response=$this->get('/')->assertOk();
        foreach (['rapidcalc-age.css','rapidcalc-date-difference.css','rapidcalc-compact.css','rapidcalc-result-layouts.css','rapidcalc-support.css'] as $file) {
            $response->assertDontSee('assets/css/'.$file,false);
        }
        $response->assertSee('property="og:title"',false);
    }
    public function test_calculator_omits_home_support_and_other_engine_assets(): void
    {
        $this->loan();
        $response=$this->get('/loan-calculator/')->assertOk();
        foreach (['rapidcalc-home-upgrade.css','rapidcalc-quick-finder.css','rapidcalc-compact-directory.css','rapidcalc-mobile-topics.css','rapidcalc-age.css','rapidcalc-date-difference.css','rapidcalc-support.css'] as $file) {
            $response->assertDontSee('assets/css/'.$file,false);
        }
        $response->assertDontSee('assets/js/rapidcalc-quick-finder.js',false);
        $response->assertDontSee('assets/js/rapidcalc-compact-directory.js',false);
        $response->assertSee('calculator-ui',false);
    }
    public function test_rendered_schema_has_real_context_keys_and_no_compiled_php(): void
    {
        $this->loan();
        foreach (['/','/loan-calculator/','/finance/'] as $path) {
            $html=$this->get($path)->assertOk()->getContent();
            preg_match_all('~<script[^>]*type=[\'"]application/ld\+json[\'"][^>]*>(.*?)</script>~si',$html,$matches);
            $this->assertNotEmpty($matches[1],$path.' has no JSON-LD');
            foreach ($matches[1] as $json) {
                $this->assertStringNotContainsString('<?php',$json);
                $this->assertStringNotContainsString('contextArgs',$json);
                $data=json_decode($json,true,512,JSON_THROW_ON_ERROR);
                $this->assertSame('https://schema.org',rtrim($data['@context']??'','/'));
            }
        }
    }
    public function test_numeric_dropdown_default_matches_html_value(): void
    {
        foreach (['8', 8] as $default) {
            $html=view('calculators.inputs', ['definition'=>['fields'=>[[
                'name'=>'count', 'label'=>'Count', 'type'=>'select',
                'default'=>$default, 'options'=>[1=>'1', 8=>'8'],
            ]]]])->render();
            $this->assertMatchesRegularExpression('~value="8"\\s+selected~',$html);
            $this->assertDoesNotMatchRegularExpression('~value="1"\\s+selected~',$html);
        }
    }
    public function test_staging_indexing_setting_is_respected(): void
    {
        config(['rapidcalc_admin.indexable'=>false]);
        $this->get('/')->assertOk()->assertSee('noindex,nofollow',false);
    }
}
