<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Models\RapidCalcGuide;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcGuidesTest extends TestCase {
 use RefreshDatabase;
 private function admin(): User {$u=User::factory()->create();$u->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>'owner'])->save();return $u;}
 private function data(): array {return ['slug'=>'how-to-scale-a-recipe','title'=>'How to Scale a Recipe','excerpt'=>'A practical ratio example.','seo_title'=>'Scale a Recipe | RapidCalc','seo_description'=>'Use ratios to scale recipes.','sections'=>[['heading'=>'Worked example','body'=>'<script>alert(1)</script>']],'published'=>0];}
 public function test_guide_admin_is_protected(): void {
  $this->get('/admin/guides')->assertRedirect('/admin/login');
  $this->post('/admin/guides',$this->data())->assertRedirect('/admin/login');
  $this->actingAs(User::factory()->create())->get('/admin/guides')->assertForbidden();
 }
 public function test_draft_can_be_previewed_but_not_seen_publicly(): void {
  $this->actingAs($this->admin())->post('/admin/guides',$this->data())->assertRedirect();
  $guide=RapidCalcGuide::first();
  $this->get('/guides/'.$guide->slug.'/')->assertNotFound();
  $this->get('/guides/')->assertOk()->assertDontSee($guide->title);
  $this->get('/admin/guides/'.$guide->id.'/preview')->assertOk()->assertHeader('X-Robots-Tag','noindex, nofollow')->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;',false);
 }
 public function test_publication_updates_listing_canonical_and_sitemap(): void {
  $data=$this->data();$data['published']=1;
  $this->actingAs($this->admin())->post('/admin/guides',$data)->assertRedirect();
  $guide=RapidCalcGuide::first();
  $this->get('/guides/')->assertOk()->assertSee($guide->title);
  $this->get('/guides/'.$guide->slug.'/')->assertOk()->assertSee('<link rel="canonical" href="'.$guide->publicUrl().'">',false)->assertDontSee('<script>alert(1)</script>',false);
  config(['rapidcalc_admin.indexable'=>true]);$this->get('/sitemap.xml')->assertOk()->assertSee($guide->publicUrl(),false);
  $guide->update(['published'=>false]);$this->get('/sitemap.xml')->assertOk()->assertDontSee($guide->publicUrl(),false);
 }
 public function test_bad_source_urls_and_duplicate_slugs_are_rejected(): void {
  $this->actingAs($this->admin());$data=$this->data();$data['source_urls']='javascript:alert(1)';
  $this->post('/admin/guides',$data)->assertSessionHasErrors('source_urls');
  $data=$this->data();$this->post('/admin/guides',$data)->assertRedirect();
  $this->post('/admin/guides',$data)->assertSessionHasErrors('slug');
 }
 public function test_stale_guide_save_is_rejected(): void {
  $this->actingAs($this->admin())->post('/admin/guides',$this->data());$guide=RapidCalcGuide::first();
  $data=$this->data();unset($data['slug']);$data['updated_at']=$guide->getRawOriginal('updated_at');$data['title']='Updated guide';
  $this->put('/admin/guides/'.$guide->id,$data)->assertRedirect();
  $this->put('/admin/guides/'.$guide->id,$data)->assertSessionHasErrors('conflict');
 }
 public function test_related_calculator_link_only_appears_when_published(): void {
  $this->artisan('rapidcalc:install-shared')->assertExitCode(0);
  $calculator=\App\Models\RapidCalcPage::where('slug','time-calculator')->first();
  $data=$this->data();$data['published']=1;$data['related_calculator_id']=$calculator->id;
  $this->actingAs($this->admin())->post('/admin/guides',$data);$guide=RapidCalcGuide::first();
  $this->get('/guides/'.$guide->slug.'/')->assertOk()->assertDontSee('Open calculator');
  $calculator->update(['published'=>true]);
  $this->get('/guides/'.$guide->slug.'/')->assertOk()->assertSee('Open calculator');
  $this->get('/time-calculator/')->assertOk()->assertSee($guide->title);
 }
}
