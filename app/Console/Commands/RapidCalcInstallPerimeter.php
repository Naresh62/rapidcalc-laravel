<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallPerimeter extends Command {
 protected $signature='rapidcalc:install-perimeter {--publish : Publish only a newly created perimeter calculator}';
 protected $description='Create the Perimeter Calculator without replacing existing content';
 public function handle(): int {
  $data=config('rapidcalc_perimeter_starter');
  if(!is_array($data)||!isset($data['slug'])||!config('rapidcalc_engines.perimeter')){$this->error('Perimeter configuration is missing. Clear Laravel config caches.');return self::FAILURE;}
  $created=false;
  $page=DB::transaction(function()use($data,&$created){
   $existing=RapidCalcPage::where('slug',$data['slug'])->first();
   if($existing)return $existing;
   $page=new RapidCalcPage;
   $page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();
   $created=true;return $page;
  });
  if($page->engine!=='perimeter'){$this->error('This slug already belongs to a different engine. No existing content was changed.');return self::FAILURE;}
  $this->info($created?'Perimeter Calculator created.':'Existing calculator preserved, including edits and publication state.');
  $this->line('Status: '.($page->published?'Published':'Draft'));
  $this->line('URL: '.RapidCalcUrl::page($page));
  if(!$page->published)$this->line('Publish the existing draft from the calculator admin when ready.');
  return self::SUCCESS;
 }
}
