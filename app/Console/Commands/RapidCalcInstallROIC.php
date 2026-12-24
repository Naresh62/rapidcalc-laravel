<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallROIC extends Command {
 protected $signature='rapidcalc:install-roic {--publish : Publish a newly created page}';
 protected $description='Install ROIC Calculator while preserving existing content';
 public function handle(): int {
  $data=config('rapidcalc_roic_starter');
  if(!is_array($data)||!config('rapidcalc_engines.roic')){$this->error('Configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;
  $page=DB::transaction(function()use($data,&$created){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();if($existing)return $existing;
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='roic'){$this->error('Slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'ROIC Calculator created.':'Existing ROIC Calculator preserved.');
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
