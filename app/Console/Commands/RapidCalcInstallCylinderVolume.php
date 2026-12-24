<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallCylinderVolume extends Command {
 protected $signature='rapidcalc:install-cylinder-volume {--publish : Publish a newly created page}';
 protected $description='Install Cylinder Volume calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_cylinder_volume_starter');
  if(!is_array($data)||!config('rapidcalc_engines.cylinder-volume')){$this->error('CylinderVolume configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='cylinder-volume'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Cylinder Volume Calculator created.':($upgraded?'Existing CylinderVolume engine upgraded; text and publication state preserved.':'Existing CylinderVolume page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
