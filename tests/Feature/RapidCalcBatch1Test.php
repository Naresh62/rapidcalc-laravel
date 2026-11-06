<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Models\RapidCalcGuide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcBatch1Test extends TestCase {
 use RefreshDatabase;
 public function test_batch_seeds_seven_draft_pairs_and_preserves_edits(): void {
  $this->artisan('rapidcalc:install-batch1')->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',7);$this->assertDatabaseCount('rapidcalc_guides',7);
  $this->assertSame(0,RapidCalcPage::where('published',true)->count());$this->assertSame(0,RapidCalcGuide::where('published',true)->count());
  $page=RapidCalcPage::where('slug','ratio-calculator')->firstOrFail();$page->update(['title'=>'Reviewed ratio title','published'=>true]);
  $guide=RapidCalcGuide::where('related_calculator_id',$page->id)->firstOrFail();$guide->update(['title'=>'Reviewed guide title']);
  $this->artisan('rapidcalc:install-batch1')->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',7);$this->assertDatabaseCount('rapidcalc_guides',7);
  $this->assertDatabaseHas('rapidcalc_pages',['title'=>'Reviewed ratio title','published'=>true]);$this->assertDatabaseHas('rapidcalc_guides',['title'=>'Reviewed guide title']);
 }
 public function test_new_engines_preview_and_published_pages_use_the_shared_template(): void {
  $this->artisan('rapidcalc:install-batch1')->assertExitCode(0);$admin=User::factory()->create();$admin->forceFill(['is_rapidcalc_admin'=>true])->save();$this->actingAs($admin);
  foreach(['grade','slope','volume'] as $engine){
   $page=RapidCalcPage::where('engine',$engine)->firstOrFail();
   $preview=$this->get('/admin/pages/'.$page->id.'/preview')->assertOk()->assertHeader('X-Robots-Tag','noindex, nofollow')->assertSee('data-engine="'.$engine.'"',false);
   if($engine==='grade')$preview->assertSee('data-repeatable',false);
   $this->get('/utility/'.$page->slug.'/')->assertNotFound();$page->update(['published'=>true]);
   $this->get('/utility/'.$page->slug.'/')->assertOk()->assertSee('data-engine="'.$engine.'"',false);
  }
 }
 public function test_published_pair_links_both_directions_and_sitemap(): void {
  $this->artisan('rapidcalc:install-batch1')->assertExitCode(0);
  $page=RapidCalcPage::where('slug','grade-calculator')->firstOrFail();$guide=RapidCalcGuide::where('related_calculator_id',$page->id)->firstOrFail();
  $page->update(['published'=>true]);$guide->update(['published'=>true,'published_at'=>now()]);
  $this->get('/utility/grade-calculator/')->assertOk()->assertSee($guide->title);
  $this->get('/guides/'.$guide->slug.'/')->assertOk()->assertSee('Open calculator');
  config(['rapidcalc_admin.indexable'=>true]);$this->get('/sitemap.xml')->assertOk()->assertSee('/utility/grade-calculator/',false)->assertSee($guide->publicUrl(),false);
 }
}
