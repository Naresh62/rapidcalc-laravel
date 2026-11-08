<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallAge extends Command {
 protected $signature='rapidcalc:install-age {--publish : Publish a newly created age calculator}';
 protected $description='Create the Age Calculator without replacing existing content';
 public function handle(): int {
  $data=config('rapidcalc_age_starter');
  if(!is_array($data)||!isset($data['slug'])||!config('rapidcalc_engines.age')){$this->error('Age configuration is missing. Clear Laravel configuration caches.');return self::FAILURE;}
  $created=false;
  $page=DB::transaction(function()use($data,&$created){
   $existing=RapidCalcPage::where('slug',$data['slug'])->first();
   if($existing)return $existing;
   $page=new RapidCalcPage;
   $page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();
   $created=true;return $page;
  });
  if($page->engine!=='age'){$this->error('The age-calculator slug belongs to a different engine. No existing content was changed.');return self::FAILURE;}
  $this->info($created?'Age Calculator created.':'Age Calculator already exists; its content and publication state were preserved.');
  $this->line('Status: '.($page->published?'Published':'Draft'));
  $this->line('URL: '.RapidCalcUrl::page($page));
  if(!$page->published)$this->line('Publish it in the existing calculator admin when ready.');
  return self::SUCCESS;
 }
}
