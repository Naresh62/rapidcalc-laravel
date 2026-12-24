<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveActivity as Activity;
use App\Support\CalculatorGroveAuthors as Authors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
class CalculatorGroveTeamController extends Controller {
    private function byteLimit(): \Closure {return function($attribute,$value,$fail){if(is_string($value)&&strlen($value)>72)$fail('Use at most 72 bytes for the password.');};}
    private function passwordRule(): Password {return Password::min(12)->mixedCase()->numbers()->symbols();}
    private function teamMember(User $user): void {abort_unless(array_key_exists((string)$user->getRawOriginal('admin_role'),Access::TEAM_ROLES),403);}
    private function revokeSessions(User $user): void {
        if(config('session.driver')==='database')DB::table(config('session.table','sessions'))->where('user_id',$user->id)->delete();
    }
    private function emailAvailable(string $email,?int $except=null): void {
        $q=User::whereRaw('LOWER(email) = ?', [strtolower($email)]);
        if($except!==null)$q->where('id','!=',$except);
        if($q->exists())throw ValidationException::withMessages(['email'=>'This email is already registered.']);
    }
    public function index(){return view('rapidcalc-admin.users.index',['members'=>User::whereNotNull('admin_role')->orderBy('name')->paginate(30),'roles'=>Access::ROLES]);}
    public function create(){return view('rapidcalc-admin.users.edit',['member'=>null,'roles'=>Access::TEAM_ROLES]);}
    public function edit(User $user){$this->teamMember($user);return view('rapidcalc-admin.users.edit',['member'=>$user,'roles'=>Access::TEAM_ROLES]);}
    public function store(Request $request){
        $d=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:254','role'=>['required',Rule::in(array_keys(Access::TEAM_ROLES))],'password'=>['required','confirmed','max:72',$this->byteLimit(),$this->passwordRule()],...Authors::profileRules($request->input('role')==='author')]);
        $d['email']=strtolower(trim($d['email'])); $this->emailAvailable($d['email']);
        DB::transaction(function()use($d){
            $user=new User;
            $user->forceFill(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'is_rapidcalc_admin'=>true,'admin_role'=>$d['role'],'admin_must_change_password'=>true,...Authors::profileValues($d)])->save();
            Activity::record('created','team_user',$user->id);
        });
        return redirect()->route('rapidcalc.admin.users.index')->with('status','Team user created. They must change their temporary password at first sign-in.');
    }
    public function update(Request $request,User $user){
        $this->teamMember($user);
        $d=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:254','role'=>['required',Rule::in(array_keys(Access::TEAM_ROLES))],'active'=>'required|boolean','password'=>['nullable','confirmed','max:72',$this->byteLimit(),$this->passwordRule()],...Authors::profileRules($request->input('role')==='author')]);
        $d['email']=strtolower(trim($d['email']));$this->emailAvailable($d['email'],$user->id);
        DB::transaction(function()use($d,$user){
            $member=User::whereKey($user->id)->lockForUpdate()->firstOrFail();$this->teamMember($member);
            $securityChange=$member->email!==$d['email']||$member->getRawOriginal('admin_role')!==$d['role']||(bool)$member->getRawOriginal('is_rapidcalc_admin')!==(bool)$d['active']||!empty($d['password']);
            $values=['name'=>$d['name'],'email'=>$d['email'],'admin_role'=>$d['role'],'is_rapidcalc_admin'=>(bool)$d['active'],...Authors::profileValues($d,$member)];
            if($member->email!==$d['email'])$values['email_verified_at']=null;
            if(!empty($d['password']))$values+=['password'=>Hash::make($d['password']),'admin_must_change_password'=>true];
            if($securityChange){$values['remember_token']=null;$this->revokeSessions($member);}
            $member->forceFill($values)->save();
            Activity::record('updated','team_user',$member->id);
        });
        return redirect()->route('rapidcalc.admin.users.index')->with('status','Team user updated.');
    }
    public function account(Request $request){return view('rapidcalc-admin.users.account',['mustChange'=>(bool)$request->user()->getRawOriginal('admin_must_change_password')]);}
    public function password(Request $request){
        $d=$request->validate(['current_password'=>'required|current_password','password'=>['required','confirmed','different:current_password','max:72',$this->byteLimit(),$this->passwordRule()]]);
        $user=$request->user();
        DB::transaction(function()use($user,$d){
            $user->forceFill(['password'=>Hash::make($d['password']),'remember_token'=>null,'admin_must_change_password'=>false])->save();
            $this->revokeSessions($user);
            Activity::record('password_changed','team_user',$user->id);
        });
        $request->session()->regenerate();
        return redirect()->route('rapidcalc.admin.index')->with('status','Password updated.');
    }
    public function authorProfile(Request $request){
        abort_unless(Authors::canAssign($request),403);
        $data=$request->validate(Authors::profileRules());
        DB::transaction(function()use($request,$data){
            $user=User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
            abort_unless(Access::role($user)==='owner',403);
            $user->forceFill(Authors::profileValues($data,$user))->save();
            Activity::record('public_profile_updated','team_user',$user->id);
        });
        return redirect()->route('rapidcalc.admin.account')->with('status','Public author profile saved. Existing bylines are unchanged.');
    }
    public function activity(){return view('rapidcalc-admin.users.activity',['events'=>DB::table('calculatorgrove_activity as a')->leftJoin('users as u','u.id','=','a.actor_id')->select('a.*','u.name as actor_name')->orderByDesc('a.id')->paginate(50)]);}
}
