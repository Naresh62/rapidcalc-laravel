<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcPage;
class RapidCalcAssetOnly178Test extends TestCase
{
    use RefreshDatabase;
    public function test_transport_minifier_is_registered_for_public_home(): void
    {
        config(['rapidcalc_assets178.html_minify'=>true]);
        $html=$this->get('/')->assertOk()->getContent();
        $this->assertSame($html, \App\Support\RapidCalcHtml178::minify($html));
        $this->assertStringNotContainsString('<!-- RapidCalc',$html);
    }
    public function test_admin_json_and_disabled_responses_remain_unchanged(): void
    {
        $middleware=new \App\Http\Middleware\RapidCalcMinifyHtml178;
        $html='<head>  <!-- RapidCalc test --> </head><body>A  B</body>';
        config(['rapidcalc_assets178.html_minify'=>true]);
        $request=\Illuminate\Http\Request::create('/admin/example','GET');
        $response=$middleware->handle($request,fn()=>response($html,200,['Content-Type'=>'text/html']));
        $this->assertSame($html,$response->getContent());
        config(['rapidcalc_assets178.html_minify'=>false]);
        $request=\Illuminate\Http\Request::create('/','GET');
        $response=$middleware->handle($request,fn()=>response($html,200,['Content-Type'=>'text/html']));
        $this->assertSame($html,$response->getContent());
        config(['rapidcalc_assets178.html_minify'=>true]);
        $request=\Illuminate\Http\Request::create('/','POST');
        $response=$middleware->handle($request,fn()=>response($html,200,['Content-Type'=>'text/html']));
        $this->assertSame($html,$response->getContent());
        $request=\Illuminate\Http\Request::create('/','GET');
        $response=$middleware->handle($request,fn()=>response($html,200,['Content-Type'=>'application/json']));
        $this->assertSame($html,$response->getContent());
    }
    public function test_home_omits_unrelated_engine_styles(): void
    {
        $response=$this->get('/')->assertOk();
        foreach (['rapidcalc-age.css','rapidcalc-date-difference.css','rapidcalc-result-layouts.css'] as $file) {
            $response->assertDontSee('assets/css/'.$file,false);
        }
    }
    public function test_calculator_keeps_engine_ui_and_omits_home_only_files(): void
    {
        RapidCalcPage::forceCreate([
            'slug'=>'loan-calculator','title'=>'Loan Calculator',
            'description'=>'Compare borrowing payments.',
            'seo_title'=>'Loan Calculator | RapidCalc',
            'seo_description'=>'Estimate loan payments and borrowing costs.',
            'category'=>'finance','engine'=>'loan','published'=>true,
            'public_path'=>'/loan-calculator/','sections'=>[],
        ]);
        $response=$this->get('/loan-calculator/')->assertOk();
        foreach (['rapidcalc-home-upgrade.css','rapidcalc-compact-directory.css','rapidcalc-quick-finder.css'] as $file) {
            $response->assertDontSee('assets/css/'.$file,false);
        }
        $response->assertDontSee('assets/js/rapidcalc-quick-finder.js',false);
        $response->assertSee('calculator-ui',false)->assertSee('data-engine="loan"',false);
    }
}
