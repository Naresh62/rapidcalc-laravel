<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallWeightedAverage extends Command {
 protected $signature='rapidcalc:install-weighted-average {--publish : Publish a newly created page}';
 protected $description='Install Weighted Average calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_weighted_average_starter');
  if(!is_array($data)||!config('rapidcalc_engines.weighted-average')){$this->error('Weighted Average configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='weighted-average'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Weighted Average Calculator created.':($upgraded?'Existing Weighted Average engine upgraded; text and publication state preserved.':'Existing Weighted Average page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
