<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcAgeTest extends TestCase {
 use RefreshDatabase;
 public function test_age_installs_as_draft_and_preserves_existing_edits(): void {
  $this->artisan('rapidcalc:install-age')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','age-calculator')->firstOrFail();
  $this->assertFalse($page->published);
  $page->update(['title'=>'My age page']);
  $this->artisan('rapidcalc:install-age',['--publish'=>true])->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',1);
  $page->refresh();$this->assertSame('My age page',$page->title);$this->assertFalse($page->published);
 }
 public function test_new_published_age_page_renders_dates_and_calendar_guide(): void {
  $this->artisan('rapidcalc:install-age',['--publish'=>true])->assertExitCode(0);
  $page=RapidCalcPage::where('slug','age-calculator')->firstOrFail();
  $this->assertTrue($page->published);
  $this->get(RapidCalcUrl::path('utility','age-calculator'))->assertOk()
   ->assertSee('data-engine="age"',false)->assertSee('type="date"',false)
   ->assertSee('calc-birth_date',false)->assertSee('calc-as_of_date',false)
   ->assertSee('data-default-today',false)->assertSee('Leap years and 29 February birthdays');
  $this->get('/')->assertOk()->assertSee(RapidCalcUrl::page($page),false);
 }
 public function test_unpublished_age_is_private_and_excluded_from_sitemap(): void {
  $this->artisan('rapidcalc:install-age')->assertExitCode(0);
  $this->get(RapidCalcUrl::path('utility','age-calculator'))->assertNotFound();
  config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/age-calculator/',false);
 }
}
