<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallDownloadTime extends Command {
 protected $signature='rapidcalc:install-downloadtime {--publish : Publish a newly created page}';
 protected $description='Install Download Time Calculator while preserving existing content';
 public function handle(): int {
  $data=config('rapidcalc_downloadtime_starter');
  if(!is_array($data)||!config('rapidcalc_engines.downloadtime')){$this->error('DownloadTime configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='downloadtime'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Download Time Calculator created.':($upgraded?'Existing DownloadTime engine upgraded; text and publication state preserved.':'Existing DownloadTime page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
