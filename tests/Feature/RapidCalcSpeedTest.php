<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Models\RapidCalcPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcSpeedTest extends TestCase {
 use RefreshDatabase;
 public function test_speed_starter_stays_draft_and_repeated_install_keeps_edits(): void {
  $this->artisan('rapidcalc:install-speed')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','speed-distance-time-calculator')->firstOrFail();
  $this->assertFalse($page->published);$page->update(['title'=>'My reviewed title']);
  $this->artisan('rapidcalc:install-speed')->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',1);$this->assertDatabaseHas('rapidcalc_pages',['title'=>'My reviewed title']);
  $this->get('/utility/speed-distance-time-calculator/')->assertNotFound();
 }
 public function test_approved_speed_engine_renders_using_shared_inputs(): void {
  $this->artisan('rapidcalc:install-speed')->assertExitCode(0);
  $page=RapidCalcPage::firstOrFail();
  $admin=User::factory()->create();$admin->forceFill(['is_rapidcalc_admin'=>true])->save();
  $this->actingAs($admin)->get('/admin/pages/'.$page->id.'/preview')->assertOk()->assertSee('data-engine="speed-distance-time"',false)->assertSee('data-when-name="solve"',false)->assertHeader('X-Robots-Tag','noindex, nofollow');
  $page->update(['published'=>true]);
  $this->get('/utility/speed-distance-time-calculator/')->assertOk()->assertSee('calc-speed_unit',false);
 }
}
