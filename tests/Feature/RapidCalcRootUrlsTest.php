<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\RapidCalcPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcRootUrlsTest extends TestCase {
 use RefreshDatabase;
 private function page(bool $published=true): RapidCalcPage {
  $p=new RapidCalcPage;
  $p->forceFill(['slug'=>'percentage-calculator','category'=>'math','public_path'=>'/utility/percentage-calculator/','engine'=>'percentage','title'=>'Percentage Calculator','description'=>'Calculate percentages.','seo_title'=>'Percentage Calculator','seo_description'=>'Find percentage amounts.','sections'=>[['heading'=>'Formula','body'=>'P / 100 * N']],'published'=>$published])->save();
  return $p;
 }
 public function test_root_page_uses_root_canonical_and_home_links(): void {
  $this->page();$url=\App\Support\RapidCalcUrl::for('math','percentage-calculator');
  $this->get('/percentage-calculator/')->assertOk()->assertSee('<link rel="canonical" href="'.$url.'">',false);
  $this->get('/')->assertOk()->assertSee($url,false)->assertDontSee('/utility/percentage-calculator/',false);
 }
 public function test_saved_old_path_redirects_once_and_preserves_query(): void {
  $this->page();
  $this->get('/utility/percentage-calculator/?x=20&y=250')->assertStatus(301)->assertRedirect(\App\Support\RapidCalcUrl::for('math','percentage-calculator').'?x=20&y=250');
  $this->get('/percentage-calculator/?x=20&y=250')->assertOk();
  $this->get('/finance/percentage-calculator/')->assertNotFound();
 }
 public function test_drafts_are_hidden_at_both_paths(): void {
  $this->page(false);
  $this->get('/percentage-calculator/')->assertNotFound();
  $this->get('/utility/percentage-calculator/')->assertNotFound();
  $this->get('/missing-calculator/')->assertNotFound();
 }
 public function test_sitemap_excludes_legacy_urls_and_drafts(): void {
  $p=$this->page();config(['rapidcalc_admin.indexable'=>true]);
  $this->get('/sitemap.xml')->assertOk()->assertSee(url('/percentage-calculator/'),false)->assertDontSee('/utility/percentage-calculator/',false);
  $p->update(['published'=>false]);
  $this->get('/sitemap.xml')->assertOk()->assertDontSee('/percentage-calculator/',false);
 }
 public function test_admin_cannot_create_reserved_root_slug(): void {
  $admin=User::factory()->create();$admin->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();
  $this->actingAs($admin)->post('/admin/pages',['slug'=>'guides','category'=>'math','engine'=>'percentage','title'=>'Tool','description'=>'Description','seo_title'=>'Tool','seo_description'=>'Description','sections'=>[['heading'=>'Formula','body'=>'P / 100 * N']],'published'=>0])->assertSessionHasErrors('slug');
  $this->assertDatabaseCount('pages',0);
 }
}
