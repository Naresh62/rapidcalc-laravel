<?php
namespace Tests\Feature;

use App\Models\User;
use App\Support\CalculatorGroveImpersonation as Switcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CalculatorGroveImpersonationTest extends TestCase {
    use RefreshDatabase;
    private function team(string $role, bool $pending=false, bool $active=true): User {
        $u=User::factory()->create(['password'=>Hash::make('Owner-Test-Password123!')]);
        $u->forceFill(['is_rapidcalc_admin'=>$active,'admin_role'=>$role,'admin_must_change_password'=>$pending])->save();
        return $u;
    }
    public function test_owner_can_switch_to_active_member_and_return_without_changing_credentials(): void {
        $owner=$this->team('owner');
        $editor=$this->team('calculator_editor',true);
        $originalPassword=$editor->getAuthPassword();
        $url=route('rapidcalc.admin.users.impersonate.start',$editor);
        $this->actingAs($owner)->get(route('rapidcalc.admin.users.impersonate.confirm',$editor))->assertOk();
        $this->post($url,['current_password'=>'wrong-password'])->assertSessionHasErrors('current_password');
        $this->assertAuthenticatedAs($owner);
        $this->post($url,['current_password'=>'Owner-Test-Password123!'])->assertRedirect(route('rapidcalc.admin.index'));
        $this->assertAuthenticatedAs($editor);
        $this->get('/admin')->assertOk()->assertSee('Return to Owner');
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/account')->assertForbidden();
        $this->put('/admin/account/password',['current_password'=>'Owner-Test-Password123!','password'=>'New-Password123!','password_confirmation'=>'New-Password123!'])->assertForbidden();
        $this->assertSame($originalPassword,$editor->fresh()->getAuthPassword());
        $this->assertTrue((bool)$editor->fresh()->getRawOriginal('admin_must_change_password'));
        $this->assertDatabaseHas('calculatorgrove_activity',['actor_id'=>$owner->id,'action'=>'impersonation_started','subject_id'=>$editor->id]);
        $this->post(route('rapidcalc.admin.impersonation.stop'))->assertRedirect(route('rapidcalc.admin.users.index'));
        $this->assertAuthenticatedAs($owner);
        $this->assertFalse(session()->has(Switcher::KEY));
        $this->assertDatabaseHas('calculatorgrove_activity',['actor_id'=>$owner->id,'action'=>'impersonation_ended','subject_id'=>$editor->id]);
    }
    public function test_nonowners_and_disabled_targets_are_rejected(): void {
        $owner=$this->team('owner');$editor=$this->team('blog_editor');$disabled=$this->team('calculator_editor',false,false);
        $this->actingAs($editor)->post(route('rapidcalc.admin.users.impersonate.start',$owner),['current_password'=>'Owner-Test-Password123!'])->assertForbidden();
        $this->post(route('rapidcalc.admin.impersonation.stop'))->assertForbidden();
        $this->actingAs($owner)->post(route('rapidcalc.admin.users.impersonate.start',$disabled),['current_password'=>'Owner-Test-Password123!'])->assertForbidden();
        $this->post(route('rapidcalc.admin.users.impersonate.start',$owner),['current_password'=>'Owner-Test-Password123!'])->assertForbidden();
        $this->assertAuthenticatedAs($owner);
    }
    public function test_content_activity_is_attributed_to_owner_not_staff(): void {
        $owner=$this->team('owner');$editor=$this->team('calculator_editor');
        $this->actingAs($owner)->post(route('rapidcalc.admin.users.impersonate.start',$editor),['current_password'=>'Owner-Test-Password123!'])->assertRedirect();
        $this->post('/admin/pages',['title'=>'Switch draft','slug'=>'switch-test-draft','category'=>'math','engine'=>'ratio',
          'description'=>'Compare ratios.','seo_title'=>'Switch draft','seo_description'=>'Compare ratios.',
          'sections'=>[['heading'=>'Method','body'=>'Divide by the GCD.']],'published'=>0])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('calculatorgrove_activity',['actor_id'=>$owner->id,'action'=>'as_team_'.$editor->id.'_created_draft','subject_type'=>'calculator']);
        $this->assertDatabaseMissing('calculatorgrove_activity',['actor_id'=>$editor->id,'action'=>'created_draft','subject_type'=>'calculator']);
    }
    public function test_expired_switch_never_restores_owner(): void {
        $owner=$this->team('owner');$editor=$this->team('calculator_editor');
        $this->actingAs($owner)->post(route('rapidcalc.admin.users.impersonate.start',$editor),['current_password'=>'Owner-Test-Password123!'])->assertRedirect();
        $this->travel(31)->minutes();
        $this->post(route('rapidcalc.admin.impersonation.stop'))->assertRedirect(route('rapidcalc.admin.login'));
        $this->assertGuest();
        $this->assertFalse(session()->has(Switcher::KEY));
        $this->travelBack();
    }
    public function test_direct_pending_staff_login_still_requires_password_change(): void {
        $editor=$this->team('calculator_editor',true);
        $this->actingAs($editor)->get('/admin')->assertRedirect(route('rapidcalc.admin.account'));
    }
}
