<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcMobileMenuTest extends TestCase {
 use RefreshDatabase;
 public function test_public_header_loads_mobile_drawer_and_keeps_global_preferences(): void {
  $response=$this->get('/');$response->assertOk()
   ->assertSee('assets/css/rapidcalc-mobile-menu.css',false)
   ->assertSee('assets/js/preferences/mobile-menu.js',false)
   ->assertSee('rc-global-currency',false)->assertSee('rc-global-theme',false);
  $this->assertSame(1,substr_count($response->getContent(),'assets/js/preferences/mobile-menu.js'));
  $this->assertSame(1,substr_count($response->getContent(),'id="rc-global-currency"'));
 }
}
