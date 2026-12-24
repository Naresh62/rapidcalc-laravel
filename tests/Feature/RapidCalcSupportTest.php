<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\RapidCalcSupportMessage;
use App\Models\User;
class RapidCalcSupportTest extends TestCase {
 use RefreshDatabase;
 private function payload(): array{return ['name'=>'Visitor','email'=>'visitor@example.com','subject'=>'A question','message'=>'Please add another useful calculator.','consent'=>'1'];}
 private function admin(){ $u=User::factory()->create();$u->forceFill(['is_rapidcalc_admin'=>true])->save();return $u; }
 public function test_forms_are_accessible_with_own_canonical(){ $this->get('/contact-us/')->assertOk()->assertSee('Contact us')->assertSee(route('rapidcalc.support.contact'),false);$this->get('/report-a-bug/?page=/percentage-calculator/?secret=123')->assertOk()->assertSee('/percentage-calculator/',false)->assertDontSee('secret=123'); }
 public function test_contact_saves_to_inbox_and_confirms_reference(){ $this->post('/contact-us/',$this->payload())->assertRedirect(route('rapidcalc.support.contact'))->assertSessionHas('support_received');$this->assertDatabaseHas('rapidcalc_support_messages',['kind'=>'contact','status'=>'new','email'=>'visitor@example.com']); }
 public function test_bug_can_be_anonymous_email_and_drops_query(){ $d=$this->payload();unset($d['email']);$d['page_path']='/ratio-calculator/?token=private';$d['actual']='Wrong answer';$this->post('/report-a-bug/',$d)->assertRedirect();$this->assertDatabaseHas('rapidcalc_support_messages',['kind'=>'bug','page_path'=>'/ratio-calculator/','email'=>null]); }
 public function test_invalid_submission_and_honeypot_do_not_save(){ $this->post('/contact-us/',['message'=>'x'])->assertSessionHasErrors(['name','email','subject','message','consent']);$d=$this->payload();$d['company_website']='bot';$this->post('/contact-us/',$d)->assertRedirect();$this->assertDatabaseCount('rapidcalc_support_messages',0); }
 public function test_external_page_and_invalid_status_rejected(){ $d=$this->payload();$d['page_path']='https://elsewhere.example/tool';$this->post('/report-a-bug/',$d)->assertSessionHasErrors('page_path');$m=RapidCalcSupportMessage::create(['reference'=>(string)\Illuminate\Support\Str::uuid(),'kind'=>'contact','name'=>'Visitor','subject'=>'Question','message'=>'Message body','status'=>'new']);$this->actingAs($this->admin())->patch(route('rapidcalc.support.update',$m),['status'=>'unsafe','version'=>str_repeat('a',64)])->assertSessionHasErrors('status'); }
 public function test_inbox_is_private(){ $this->get('/admin/support/')->assertRedirect(route('rapidcalc.admin.login'));$this->actingAs(User::factory()->create())->get('/admin/support/')->assertForbidden(); }
 public function test_admin_escapes_content_and_rejects_stale_status(){ $m=RapidCalcSupportMessage::create(['reference'=>(string)\Illuminate\Support\Str::uuid(),'kind'=>'bug','name'=>'Visitor','subject'=>'<script>alert(1)</script>','message'=>'<img src=x onerror=alert(1)>','status'=>'new']);$m->refresh();$token=hash('sha256',$m->id.'|'.$m->status.'|'.$m->getRawOriginal('updated_at'));$this->actingAs($this->admin())->get(route('rapidcalc.support.show',$m))->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;',false)->assertDontSee('<script>alert(1)</script>',false);$this->patch(route('rapidcalc.support.update',$m),['status'=>'reviewing','version'=>$token])->assertRedirect();$this->patch(route('rapidcalc.support.update',$m),['status'=>'closed','version'=>$token])->assertSessionHasErrors('status');$this->assertSame('reviewing',$m->fresh()->status); }
 public function test_support_slugs_are_reserved(){ $this->assertContains('contact-us',\App\Support\RapidCalcUrl::reserved());$this->assertContains('report-a-bug',\App\Support\RapidCalcUrl::reserved()); }
}
