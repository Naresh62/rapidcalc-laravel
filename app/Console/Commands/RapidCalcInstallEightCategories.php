<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallEightCategories extends Command {
 protected $signature='rapidcalc:install-eight-categories {--dry-run : Preview category changes}';
 protected $description='Move mapped calculators into eight categories; preserve content, URLs and publication state';
 public function handle(): int {
  $map=['concrete-volume'=>'construction','length-converter'=>'converters','weight-converter'=>'converters','temperature'=>'converters','density'=>'science','pace'=>'sports'];
  $collisions=RapidCalcPage::whereIn('slug',['construction','converters','science','sports','everyday'])->pluck('slug');
  if($collisions->isNotEmpty()){$this->error('Category slug collision: '.$collisions->implode(', ').'. No categories changed.');return self::FAILURE;}
  return DB::transaction(function()use($map){
   $pages=RapidCalcPage::whereIn('engine',array_keys($map))->lockForUpdate()->get();$changes=[];
   foreach($pages as $p)if($p->category!==$map[$p->engine])$changes[]=['id'=>$p->id,'slug'=>$p->slug,'engine'=>$p->engine,'category'=>$p->category,'new_category'=>$map[$p->engine],'public_path'=>$p->public_path,'published'=>$p->published];
   foreach($changes as $row)$this->line($row['slug'].': '.$row['category'].' → '.$row['new_category']);
   if($this->option('dry-run')){$this->info(count($changes).' category changes planned. Database unchanged.');return self::SUCCESS;}
   if($changes){$dir=storage_path('app/rapidcalc-category-backups');if(!is_dir($dir)&&!mkdir($dir,0750,true)&&!is_dir($dir))throw new \RuntimeException('Cannot create category backup directory.');$file=$dir.'/categories-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(4)).'.json';if(file_put_contents($file,json_encode($changes,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR),LOCK_EX)===false)throw new \RuntimeException('Cannot save category backup.');foreach($changes as $row)DB::table((new RapidCalcPage)->getTable())->where('id',$row['id'])->update(['category'=>$row['new_category']]);$this->line('Backup: '.$file);}
   $this->info(count($changes).' categories updated. URLs, content and publication states preserved.');return self::SUCCESS;
  });
 }
}
