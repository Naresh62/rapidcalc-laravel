<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallIrr extends Command {
 protected $signature='rapidcalc:install-irr {--publish : Publish a newly created page}';
 protected $description='Install IRR calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_irr_starter');
  if(!is_array($data)||!config('rapidcalc_engines.irr')){$this->error('IRR configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if(in_array($existing->engine,['internal-rate-of-return'],true)){$existing->engine='irr';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='irr'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'IRR Calculator created.':($upgraded?'Existing IRR engine upgraded; text and publication state preserved.':'Existing IRR page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
