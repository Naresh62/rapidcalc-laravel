<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
use App\Support\RapidCalcUrl;
class RapidCalcInstallShared extends Command {
 protected $signature='rapidcalc:install-shared';
 protected $description='Create missing starter calculators as drafts without overwriting content';
 public function handle(): int {
  foreach(config('rapidcalc_starters',[]) as $slug=>$data){
   if(RapidCalcPage::where('slug',$slug)->exists()){$this->line('Kept existing: '.$slug);continue;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'slug'=>$slug,'public_path'=>RapidCalcUrl::path($data['category'],$slug),'published'=>false])->save();
   $this->line('Created draft: '.$slug);
  }
  $this->info('Shared system ready. Review and publish drafts from /admin.');return self::SUCCESS;
 }
}
