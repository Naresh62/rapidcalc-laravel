<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Models\RapidCalcPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
class RapidCalcSharedTest extends TestCase {
 use RefreshDatabase;
 private function admin(): User {$u=User::factory()->create();$u->forceFill(['is_rapidcalc_admin'=>true])->save();return $u;}
 private function data(): array {return ['slug'=>'test-percentage','category'=>'utility','engine'=>'percentage','title'=>'Percentage tool','description'=>'Calculate a portion.','seo_title'=>'Percentage tool','seo_description'=>'Find a percentage.','sections'=>[['heading'=>'Formula','body'=>'P / 100 * N']],'published'=>1];}
 public function test_admin_can_create_and_render_a_shared_page(): void {
  $this->actingAs($this->admin())->post('/admin/pages',$this->data())->assertRedirect();
  $this->assertDatabaseHas('rapidcalc_pages',['slug'=>'test-percentage','engine'=>'percentage','public_path'=>'/utility/test-percentage/']);
  $this->get('/utility/test-percentage/')->assertOk()->assertSee('data-engine="percentage"',false)->assertSee('calc-percentage',false);
 }
 public function test_unknown_engine_and_unsafe_slug_are_rejected(): void {
  $data=$this->data();$data['engine']='https://bad.invalid/engine.js';$data['slug']='../../admin';
  $this->actingAs($this->admin())->post('/admin/pages',$data)->assertSessionHasErrors(['engine','slug']);
  $this->assertDatabaseCount('rapidcalc_pages',0);
 }
 public function test_non_admin_cannot_create_calculators(): void {
  $this->post('/admin/pages',$this->data())->assertRedirect('/admin/login');
  $this->actingAs(User::factory()->create())->post('/admin/pages',$this->data())->assertForbidden();
 }
 public function test_starters_are_draft_and_install_is_idempotent(): void {
  $this->artisan('rapidcalc:install-shared')->assertExitCode(0);
  $this->artisan('rapidcalc:install-shared')->assertExitCode(0);
  $this->assertDatabaseCount('rapidcalc_pages',2);
  $this->get('/utility/time-calculator/')->assertNotFound();
  $page=RapidCalcPage::where('slug','time-calculator')->first();$page->update(['published'=>true]);
  $this->get('/utility/time-calculator/')->assertOk()->assertSee('data-engine="time"',false);
 }
 public function test_engine_change_requires_draft_then_separate_publish(): void {
  $this->actingAs($this->admin())->post('/admin/pages',$this->data());
  $page=RapidCalcPage::first();$data=$this->data();unset($data['slug'],$data['category']);
  $data['engine']='time';$data['updated_at']=$page->getRawOriginal('updated_at');
  $this->put('/admin/pages/'.$page->id,$data)->assertSessionHasErrors('engine');
  $page->update(['published'=>false]);$page->refresh();$data['published']=0;$data['updated_at']=$page->getRawOriginal('updated_at');
  $this->put('/admin/pages/'.$page->id,$data)->assertRedirect();
  $this->assertDatabaseHas('rapidcalc_pages',['id'=>$page->id,'engine'=>'time','published'=>false]);
 }
}
