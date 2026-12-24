<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallRetirement extends Command {
 protected $signature='rapidcalc:install-retirement {--publish : Publish a newly created page}';
 protected $description='Install Retirement growth calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_retirement_starter');
  if(!is_array($data)||!config('rapidcalc_engines.retirement-growth')){$this->error('Retirement configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if($existing->engine==='retirement'){$existing->engine='retirement-growth';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='retirement-growth'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Retirement Calculator created.':($upgraded?'Existing Retirement engine upgraded; text and publication state preserved.':'Existing Retirement page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
