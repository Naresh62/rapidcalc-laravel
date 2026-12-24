<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallFraction extends Command {
 protected $signature='rapidcalc:install-fraction {--publish : Publish a newly created page}';
 protected $description='Install Fraction calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_fraction_starter');
  if(!is_array($data)||!config('rapidcalc_engines.fraction')){$this->error('Fraction configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='fraction'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Fraction Calculator created.':($upgraded?'Existing Fraction engine upgraded; text and publication state preserved.':'Existing Fraction page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
