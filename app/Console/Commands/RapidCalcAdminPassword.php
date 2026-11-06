<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
class RapidCalcAdminPassword extends Command {
 protected $signature = 'rapidcalc:admin-password';
 protected $description = 'Reset the password of an existing RapidCalc administrator';
 public function handle(): int {
  $email = trim((string)$this->ask('Existing administrator email'));
  $user = User::where('email',$email)->where('is_rapidcalc_admin',true)->first();
  if (!$user) { $this->error('No administrator found for this email. Use the email supplied to rapidcalc:setup, or run rapidcalc:setup to create/promote an account.'); return self::FAILURE; }
  $password = (string)$this->secret('New password (at least 12 characters)');
  $confirm = (string)$this->secret('Confirm new password');
  if (strlen($password)<12 || $password!==$confirm) { $this->error('Passwords must match and contain at least 12 characters. No changes saved.'); return self::FAILURE; }
  $user->forceFill(['password'=>Hash::make($password),'remember_token'=>null])->save();
  $this->info('Password reset. Sign in with this email and new password.');
  return self::SUCCESS;
 }
}
