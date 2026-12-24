<?php
namespace Tests\Feature;
use App\Models\RapidCalcPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class RapidCalcAdminTest extends TestCase {
 use RefreshDatabase;
 private function page(): RapidCalcPage {
  $page = new RapidCalcPage;
  $page->forceFill(['slug'=>'ratio-calculator','category'=>'math','engine'=>'ratio',
   'title'=>'Ratio Calculator','description'=>'Compare two quantities.',
   'seo_title'=>'Ratio Calculator | RapidCalc','seo_description'=>'Simplify ratios.',
   'sections'=>[['heading'=>'Method','body'=>'Divide by the GCD.']], 'published'=>true])->save();
  return $page;
 }
 public function test_guests_cannot_edit_content(): void {
  $page=$this->page();
  $this->get('/admin')->assertRedirect('/admin/login');
  $this->put('/admin/pages/'.$page->id,['title'=>'Changed'])->assertRedirect('/admin/login');
  $this->assertDatabaseHas('pages',['title'=>'Ratio Calculator']);
 }
 public function test_regular_users_cannot_access_admin(): void {
  $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
 }
 public function test_drafts_disappear_and_admin_preview_is_private(): void {
  $page=$this->page(); $page->update(['published'=>false]);
  $this->get('/ratio-calculator/')->assertNotFound();
  $this->get('/')->assertOk()->assertDontSee('/ratio-calculator/');
  $admin=User::factory()->create(); $admin->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();
  $this->actingAs($admin)->get('/admin/pages/'.$page->id.'/preview')->assertOk()->assertHeader('X-Robots-Tag','noindex, nofollow');
 }
 public function test_admin_content_is_escaped_and_stale_saves_are_rejected(): void {
  $page=$this->page(); $admin=User::factory()->create(); $admin->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();
  $data=['title'=>'Updated ratio','description'=>'A short summary','seo_title'=>'Updated ratio',
   'seo_description'=>'A ratio tool','sections'=>[['heading'=>'Method','body'=>'<script>alert(1)</script>']],
   'published'=>1,'updated_at'=>$page->getRawOriginal('updated_at')];
  $this->actingAs($admin)->put('/admin/pages/'.$page->id,$data)->assertRedirect();
  $this->get('/ratio-calculator/')->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;',false)->assertDontSee('<script>alert(1)</script>',false);
  $this->put('/admin/pages/'.$page->id,$data)->assertSessionHasErrors('conflict');
 }
 public function test_sitemap_only_exposes_published_pages_when_indexing_is_enabled(): void {
  $page=$this->page();
  $this->get('/sitemap.xml')->assertNotFound();
  config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertSee('/ratio-calculator/',false);
  $page->update(['published'=>false]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/ratio-calculator/',false);
 }

 public function test_legacy_ratio_urls_redirect_and_keep_query_parameters(): void {
  $this->page();
  foreach (['/math/ratio-calculator','/utility/ratio-calculator/'] as $old) {
   $this->get($old.'?source=test')->assertStatus(301)->assertRedirect(\App\Support\RapidCalcUrl::for('math','ratio-calculator').'?source=test');
  }
  $this->get('/ratio-calculator/')->assertOk()->assertSee('rc-guide-layout',false)->assertSee('guide-section-0',false);
  $this->get('/finance/ratio-calculator/')->assertNotFound();
 }
 public function test_public_links_and_preview_use_the_preserved_canonical_url(): void {
  $page=$this->page();
  $this->get('/')->assertOk()->assertSee(url('/ratio-calculator/'),false);
  $admin=User::factory()->create(); $admin->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();
  $this->actingAs($admin)->get('/admin/pages/'.$page->id.'/preview')->assertOk()
   ->assertSee('<link rel="canonical" href="'.rtrim(url('/ratio-calculator'),'/').'/">',false);
 }
}
