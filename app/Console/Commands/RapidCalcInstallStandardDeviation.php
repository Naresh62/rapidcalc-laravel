<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallStandardDeviation extends Command {
 protected $signature='rapidcalc:install-standard-deviation {--publish : Publish a newly created page}';
 protected $description='Install Standard Deviation calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_standard_deviation_starter');
  if(!is_array($data)||!config('rapidcalc_engines.standard-deviation')){$this->error('StandardDeviation configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='standard-deviation'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Standard Deviation Calculator created.':($upgraded?'Existing StandardDeviation engine upgraded; text and publication state preserved.':'Existing StandardDeviation page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
