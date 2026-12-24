<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallInflation extends Command {
 protected $signature='rapidcalc:install-inflation {--publish : Publish a newly created page}';
 protected $description='Install Inflation calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_inflation_starter');
  if(!is_array($data)||!config('rapidcalc_engines.inflation')){$this->error('Inflation configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if(in_array($existing->engine,['purchasing-power'],true)){$existing->engine='inflation';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='inflation'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Inflation Calculator created.':($upgraded?'Existing Inflation engine upgraded; text and publication state preserved.':'Existing Inflation page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
