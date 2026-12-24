<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorGroveInfoTest extends TestCase
{
    use RefreshDatabase;
    public function test_public_information_pages_are_linked_and_indexable_when_enabled(): void
    {
        config(['rapidcalc_admin.indexable'=>true]);
        $routes=['cg.info.about'=>'About CalculatorGrove','cg.info.privacy'=>'Privacy policy','cg.info.disclaimer'=>'Disclaimer','cg.info.editorial'=>'Editorial policy'];
        foreach($routes as $name=>$title) {
            $this->get(route($name))->assertOk()->assertSee($title)
                ->assertSee('calculatorgrove-info-v162.css',false)
                ->assertSee('content="index,follow"',false);
        }
        $home=$this->get('/')->assertOk();
        $sitemap=$this->get('/sitemap.xml')->assertOk();
        foreach($routes as $name=>$title) {
            $home->assertSee(route($name),false);
            $sitemap->assertSee(route($name),false);
        }
        $this->get(route('cg.info.privacy'))->assertSee('Google My Ad Center')->assertSee('Advertising and cookies');
    }
    public function test_staging_information_pages_remain_noindex(): void
    {
        config(['rapidcalc_admin.indexable'=>false]);
        $this->get(route('cg.info.privacy'))->assertOk()->assertSee('content="noindex,nofollow"',false);
    }
}
