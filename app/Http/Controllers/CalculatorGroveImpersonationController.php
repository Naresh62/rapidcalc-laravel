<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveActivity as Activity;
use App\Support\CalculatorGroveImpersonation as Switcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CalculatorGroveImpersonationController extends Controller {
    private function authorizeStart(Request $request,User $user): void {
        abort_unless(Access::role($request->user())==='owner'&&!Switcher::active($request)&&Switcher::canSwitchTo($user),403);
    }
    public function confirm(Request $request,User $user) {
        $this->authorizeStart($request,$user);
        return view('rapidcalc-admin.users.impersonate',['member'=>$user,'role'=>Access::role($user),'minutes'=>Switcher::MINUTES]);
    }
    public function start(Request $request,User $user) {
        $this->authorizeStart($request,$user);
        $request->validate(['current_password'=>['required','string','current_password']]);
        $owner=$request->user()->fresh();$member=$user->fresh();
        abort_unless(Access::role($owner)==='owner'&&!(bool)$owner->getRawOriginal('admin_must_change_password')&&$member&&Switcher::canSwitchTo($member)&&Hash::check((string)$request->input('current_password'),$owner->getAuthPassword()),403);
        Activity::recordFor((int)$owner->id,'impersonation_started','team_user',(int)$member->id);
        Switcher::begin($request,$owner,$member);
        return redirect()->route('rapidcalc.admin.index');
    }
    public function stop(Request $request) {
        abort_unless(Switcher::active($request),403);
        $owner=Switcher::returnOwner($request);
        if(!$owner) {
            Switcher::abandon($request);
            return redirect()->route('rapidcalc.admin.login')->withErrors(['email'=>'The account-switch session expired. Sign in again.']);
        }
        Activity::recordFor((int)$owner->id,'impersonation_ended','team_user',(int)$request->user()->id);
        Switcher::restore($request,$owner);
        return redirect()->route('rapidcalc.admin.users.index')->with('status','Returned to the owner account.');
    }
}
