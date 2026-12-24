<?php
namespace Tests\Feature;

use App\Models\RapidCalcPage;
use App\Support\RapidCalcSilos;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorGroveFooterTest extends TestCase
{
    use RefreshDatabase;

    private function footer(string $path): string
    {
        $html=$this->get($path)->assertOk()
            ->assertSee('assets/css/calculatorgrove-footer-v164.css',false)
            ->getContent();
        $count=preg_match_all('~<footer class="site-footer cg-site-footer"[^>]*>(.*?)</footer>~s',$html,$matches);
        $this->assertSame(1,$count,'Each public page should have exactly one shared footer.');
        return $matches[1][0];
    }

    private function page(string $slug,string $category,string $engine,bool $published): void
    {
        RapidCalcPage::forceCreate([
            'slug'=>$slug,'public_path'=>'/'.$slug.'/','category'=>$category,'engine'=>$engine,
            'title'=>$slug,'description'=>'A calculator test.',
            'seo_title'=>'A calculator test','seo_description'=>'A calculator test.',
            'sections'=>[],'published'=>$published,
        ]);
    }

    public function test_shared_footer_links_are_present_across_public_pages(): void
    {
        $this->page('loan-calculator','finance','loan',true);
        foreach (['/','/loan-calculator/','/privacy-policy','/contact-us/','/guides','/blog','/finance/'] as $path) {
            $footer=$this->footer($path);
            foreach (['cg.info.about','cg.info.privacy','cg.info.disclaimer','cg.info.editorial','cg.info.terms','rapidcalc.guides.index','calculatorgrove.blog.index','rapidcalc.support.contact'] as $name) {
                $this->assertStringContainsString('href="'.route($name).'"',$footer);
            }
            $normalizedPath = rtrim($path, '/') ?: '/';
            $this->assertTrue(
                str_contains($footer, 'href="'.e(route('rapidcalc.support.bug',['page'=>$path])).'"') ||
                str_contains($footer, 'href="'.e(route('rapidcalc.support.bug',['page'=>$normalizedPath])).'"')
            );
            $this->assertStringContainsString('href="'.route('rapidcalc.home').'#calculators"',$footer);
            $this->assertStringContainsString('href="'.RapidCalcSilos::url('finance').'"',$footer);
            $this->assertStringNotContainsString('rc-support-links',$footer);
        }
    }

    public function test_categories_are_only_linked_when_they_have_published_tools(): void
    {
        $this->page('loan-calculator','finance','loan',true);
        $this->page('bmi-draft','health','bmi',false);
        $footer=$this->footer('/');
        $this->assertStringContainsString('href="'.RapidCalcSilos::url('finance').'"',$footer);
        $this->assertStringNotContainsString('href="'.RapidCalcSilos::url('health').'"',$footer);
    }

    public function test_empty_categories_and_staging_footer_render_safely(): void
    {
        config(['rapidcalc_admin.indexable'=>false]);
        $footer=$this->footer('/');
        $this->assertStringContainsString('cg-footer-grid--no-categories',$footer);
        $this->assertStringNotContainsString('cg-footer-categories-heading',$footer);
        $this->assertStringContainsString('Staging preview',$footer);
        $this->assertStringContainsString('href="'.route('cg.info.terms').'"',$footer);
    }
}
