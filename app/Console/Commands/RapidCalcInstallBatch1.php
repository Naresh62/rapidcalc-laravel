<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Models\RapidCalcGuide;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallBatch1 extends Command {
 protected $signature='rapidcalc:install-batch1';
 protected $description='Create missing Batch 1 calculator/guide drafts without replacing existing records';
 public function handle(): int {
  $batch=config('rapidcalc_batch1');
  $ratio=config('rapidcalc.calculators.ratio-calculator');
  $candidates=$ratio ? ['ratio-calculator'=>[...$ratio,'sections'=>config('rapidcalc_guide.sections',[])]] : [];
  $candidates=array_merge($candidates,config('rapidcalc_starters',[]));
  $speed=config('rapidcalc_speed_starter');if($speed)$candidates['speed-distance-time-calculator']=$speed;
  $candidates=array_merge($candidates,$batch['calculators']);
  $counts=DB::transaction(function()use($batch,$candidates){
   $counts=['calculators'=>0,'guides'=>0,'kept'=>0];
   foreach($batch['guides'] as $calculatorSlug=>$guideData){
    $page=RapidCalcPage::where('slug',$calculatorSlug)->first();
    if(!$page){
     if(!isset($candidates[$calculatorSlug]))throw new \RuntimeException('Missing starter for '.$calculatorSlug.'. No records committed.');
     $data=$candidates[$calculatorSlug];$page=new RapidCalcPage;
     $page->forceFill([...$data,'slug'=>$calculatorSlug,'public_path'=>RapidCalcUrl::path($data['category'],$calculatorSlug),'published'=>false])->save();$counts['calculators']++;
    }else{$counts['kept']++;}
    if(RapidCalcGuide::where('slug',$guideData['slug'])->exists()){$counts['kept']++;continue;}
    $guide=new RapidCalcGuide;$guide->forceFill([...$guideData,'related_calculator_id'=>$page->id,'published'=>false,'published_at'=>null])->save();$counts['guides']++;
   }
   return $counts;
  });
  $this->info('Batch 1 installed. New calculators: '.$counts['calculators'].'; new guides: '.$counts['guides'].'; existing records kept: '.$counts['kept']);
  $this->line('All newly created records are DRAFT. Existing publish states and content are unchanged.');
  $this->line('Calculators: '.route('rapidcalc.admin.index'));
  $this->line('Guides: '.route('rapidcalc.admin.guides.index'));
  return self::SUCCESS;
 }
}
