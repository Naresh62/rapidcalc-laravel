<?php
namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class CalculatorGroveImpersonation {
    public const KEY='calculatorgrove_owner_switch';
    public const MINUTES=30;

    public static function canSwitchTo(User $user): bool {
        return isset(CalculatorGroveAccess::TEAM_ROLES[CalculatorGroveAccess::role($user)??'']);
    }
    private static function credentialFingerprint(User $user): string {
        return hash_hmac('sha256',(string)$user->getAuthPassword(),(string)config('app.key'));
    }
    public static function marker(Request $request): ?array {
        if(!$request->hasSession()) return null;
        $value=$request->session()->get(self::KEY);
        return is_array($value)?$value:null;
    }
    public static function active(Request $request): bool {
        return $request->hasSession() && $request->session()->has(self::KEY);
    }
    public static function begin(Request $request,User $owner,User $target): void {
        $marker=['owner_id'=>(int)$owner->id,'target_id'=>(int)$target->id,
            'owner_fingerprint'=>self::credentialFingerprint($owner),
            'target_fingerprint'=>self::credentialFingerprint($target),
            'expires_at'=>now()->addMinutes(self::MINUTES)->timestamp];
        // Preserve no privileged session state in the target workspace.
        $request->session()->invalidate();
        Auth::login($target,false);
        $request->session()->regenerateToken();
        $request->session()->put(self::KEY,$marker);
    }
    public static function returnOwner(Request $request): ?User {
        $marker=self::marker($request); $target=$request->user();
        if(!$marker || !$target || (int)($marker['target_id']??0)!==(int)$target->id
            || (int)($marker['expires_at']??0)<=now()->timestamp || !self::canSwitchTo($target)
            || !hash_equals((string)($marker['target_fingerprint']??''),self::credentialFingerprint($target)))return null;
        $owner=User::find((int)($marker['owner_id']??0));
        if(CalculatorGroveAccess::role($owner)!=='owner'||(bool)$owner->getRawOriginal('admin_must_change_password')
            || !hash_equals((string)($marker['owner_fingerprint']??''),self::credentialFingerprint($owner)))return null;
        return $owner;
    }
    public static function restore(Request $request,User $owner): void {
        $request->session()->invalidate();
        Auth::login($owner,false);
        $request->session()->regenerateToken();
    }
    public static function abandon(Request $request): void {
        // Do not rotate the real staff member's remember token or modify their password.
        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
