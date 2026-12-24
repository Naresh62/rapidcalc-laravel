<?php
namespace App\Http\Middleware;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveImpersonation as Switcher;
use Closure;
use Illuminate\Http\Request;
class RapidCalcAdmin {
    public function handle(Request $request,Closure $next) {
        $switching=Switcher::active($request);
        if($switching) {
            if(!Switcher::returnOwner($request)) {
                Switcher::abandon($request);
                return redirect()->route('rapidcalc.admin.login')->withErrors(['email'=>'The account-switch session expired. Sign in again.']);
            }
            // Staff credentials and personal account settings cannot be changed from an owner switch.
            abort_if(in_array($request->route()?->getName(),['rapidcalc.admin.account','rapidcalc.admin.account.password','rapidcalc.admin.account.author'],true),403);
        }
        if(!auth()->check())return redirect()->route('rapidcalc.admin.login');
        $user=$request->user(); abort_unless(Access::role($user),403);
        $name=$request->route()?->getName();
        if(!$switching && (bool)$user->getRawOriginal('admin_must_change_password') && !in_array($name,['rapidcalc.admin.account','rapidcalc.admin.account.password','rapidcalc.admin.logout'],true))
            return redirect()->route('rapidcalc.admin.account');
        $ability=Access::routeAbility($name,$request->route('kind'));
        abort_unless($ability!==null&&Access::allows($user,$ability),403);
        return $next($request)->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store');
    }
}
