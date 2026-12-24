<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
class RapidCalcSetup extends Command {
 protected $signature = 'rapidcalc:setup';
 protected $description = 'Seed missing calculator content and create or promote an administrator';
 public function handle(): int {
  foreach (config('rapidcalc.calculators', []) as $slug=>$page) {
   if (RapidCalcPage::where('slug',$slug)->exists()) continue;
   $record = new RapidCalcPage;
   $record->forceFill([...$page,'slug'=>$slug,'sections'=>config('rapidcalc_guide.sections',[])])->save();
  }
  $email = trim((string)$this->ask('Administrator email'));
  if (!filter_var($email,FILTER_VALIDATE_EMAIL)) { $this->error('Invalid email'); return self::FAILURE; }
  $user = User::where('email',$email)->first();
  if ($user) {
   if (!$this->confirm('Promote this existing user to RapidCalc administrator?',false)) return self::FAILURE;
  } else {
   $password = (string)$this->secret('New password (at least 12 characters)');
   if (strlen($password)<12 || $password !== (string)$this->secret('Confirm password')) {
    $this->error('Password must match and contain at least 12 characters.'); return self::FAILURE;
   }
   $user = new User;
   $user->forceFill(['name'=>'RapidCalc Admin','email'=>$email,'password'=>Hash::make($password)])->save();
  }
  DB::table('users')->where('id',$user->id)->update(['is_rapidcalc_admin'=>true,'admin_role'=>'owner','admin_must_change_password'=>false]);
  $this->info('Ready. Open /admin/login. Existing content has not been overwritten.');
  return self::SUCCESS;
 }
}
