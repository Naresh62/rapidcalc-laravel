<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcPreferencesTest extends TestCase {
 use RefreshDatabase;
 public function test_public_home_has_shared_preference_controls_and_assets(): void {
  $response=$this->get('/');$response->assertOk()
   ->assertSee('rc-global-currency',false)->assertSee('rc-global-theme',false)
   ->assertSee('assets/js/preferences/bootstrap.js',false)
   ->assertSee('assets/js/preferences/preferences.js',false)
   ->assertSee('assets/css/rapidcalc-preferences.css',false);
  $this->assertSame(1,substr_count($response->getContent(),'id="rc-global-theme"'));
  $this->assertSame(1,substr_count($response->getContent(),'id="rc-global-currency"'));
 }
 public function test_partial_has_system_default_and_unambiguous_currency_help(): void {
  $html=view('layouts.rapidcalc-preferences')->render();
  $this->assertStringContainsString('<option value="system">System</option>',$html);
  $this->assertStringContainsString('Amounts are not converted.',$html);
  $this->assertStringContainsString('aria-describedby="rc-currency-help"',$html);
 }
}
