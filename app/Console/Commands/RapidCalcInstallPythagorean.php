<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallPythagorean extends Command {
 protected $signature='rapidcalc:install-pythagorean {--publish : Publish only a newly created pythagorean calculator}';
 protected $description='Create the Pythagorean Calculator without replacing existing content';
 public function handle(): int {
  $data=config('rapidcalc_pythagorean_starter');
  if(!is_array($data)||!isset($data['slug'])||!config('rapidcalc_engines.pythagorean')){$this->error('Pythagorean configuration is missing. Clear Laravel config caches.');return self::FAILURE;}
  $created=false;
  $page=DB::transaction(function()use($data,&$created){
   $existing=RapidCalcPage::where('slug',$data['slug'])->first();
   if($existing)return $existing;
   $page=new RapidCalcPage;
   $page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();
   $created=true;return $page;
  });
  if($page->engine!=='pythagorean'){$this->error('This slug already belongs to a different engine. No existing content was changed.');return self::FAILURE;}
  $this->info($created?'Pythagorean Calculator created.':'Existing calculator preserved, including edits and publication state.');
  $this->line('Status: '.($page->published?'Published':'Draft'));
  $this->line('URL: '.RapidCalcUrl::page($page));
  if(!$page->published)$this->line('Publish the existing draft from the calculator admin when ready.');
  return self::SUCCESS;
 }
}
