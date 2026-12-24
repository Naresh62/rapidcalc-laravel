<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallRentVsBuy extends Command {
 protected $signature='rapidcalc:install-rent-vs-buy {--publish : Publish a newly created page}';
 protected $description='Install Rent vs Buy calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_rent_vs_buy_starter');
  if(!is_array($data)||!config('rapidcalc_engines.rent-vs-buy')){$this->error('Rent vs Buy configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if(in_array($existing->engine,['rent-buy'],true)){$existing->engine='rent-vs-buy';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='rent-vs-buy'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Rent vs Buy Calculator created.':($upgraded?'Existing Rent vs Buy engine upgraded; text and publication state preserved.':'Existing Rent vs Buy page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
