<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallHydrostaticPressure extends Command {
 protected $signature='rapidcalc:install-hydrostaticpressure {--publish : Publish a newly created page}';
 protected $description='Install Hydrostatic Pressure Calculator while preserving existing content';
 public function handle(): int {
  $data=config('rapidcalc_hydrostaticpressure_starter');
  if(!is_array($data)||!config('rapidcalc_engines.hydrostaticpressure')){$this->error('Configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;
  $page=DB::transaction(function()use($data,&$created){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();if($existing)return $existing;
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='hydrostaticpressure'){$this->error('Slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Hydrostatic Pressure Calculator created.':'Existing Hydrostatic Pressure Calculator preserved.');
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
