<?php
namespace App\Console\Commands;
use App\Models\RapidCalcGuide;
use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
class RapidCalcDemoGuide extends Command {
 protected $signature='rapidcalc:demo-guide';
 protected $description='Create one original demo article as a draft, without overwriting an existing guide';
 public function handle(): int {
  $data=config('rapidcalc_demo_guide');
  $guide=RapidCalcGuide::where('slug',$data['slug'])->first();
  if(!$guide){
   $calculator=RapidCalcPage::where('slug','ratio-calculator')->first();
   $guide=new RapidCalcGuide;
   $guide->forceFill([...$data,'published'=>false,'published_at'=>null,'related_calculator_id'=>$calculator?->id])->save();
   $this->info('Demo guide created as DRAFT.');
   if(!$calculator)$this->warn('Ratio Calculator record not found; choose a related calculator in the editor.');
  } else {$this->info('Existing guide kept unchanged.');}
  $this->line('Edit: '.route('rapidcalc.admin.guides.edit',$guide));
  $this->line('Saved preview (admin login required): '.route('rapidcalc.admin.guides.preview',$guide));
  return self::SUCCESS;
 }
}
