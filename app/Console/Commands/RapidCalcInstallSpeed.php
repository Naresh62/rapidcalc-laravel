<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
class RapidCalcInstallSpeed extends Command {
 protected $signature='rapidcalc:install-speed';
 protected $description='Create the speed-distance-time calculator as a draft without overwriting existing content';
 public function handle(): int {
  $data=config('rapidcalc_speed_starter');$page=RapidCalcPage::where('slug',$data['slug'])->first();
  if($page){$this->info('Existing calculator kept unchanged.');}
  else{$page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>'/utility/speed-distance-time-calculator/','published'=>false])->save();$this->info('Speed-distance-time calculator created as DRAFT.');}
  $this->line('Edit: '.route('rapidcalc.admin.edit',$page));
  $this->line('Saved preview: '.route('rapidcalc.admin.preview',$page));
  return self::SUCCESS;
 }
}
