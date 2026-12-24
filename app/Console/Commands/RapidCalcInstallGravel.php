<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallGravel extends Command {
 protected $signature='rapidcalc:install-gravel {--publish : Publish a newly created page}';
 protected $description='Install Gravel Calculator while preserving existing content';
 public function handle(): int {
  $data=config('rapidcalc_gravel_starter');
  if(!is_array($data)||!config('rapidcalc_engines.gravel')){$this->error('Gravel configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='gravel'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Gravel Calculator created.':($upgraded?'Existing Gravel engine upgraded; text and publication state preserved.':'Existing Gravel page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
