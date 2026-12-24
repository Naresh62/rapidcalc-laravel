<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallSalesTax extends Command {
 protected $signature='rapidcalc:install-sales-tax {--publish : Publish a newly created page}';
 protected $description='Install Sales Tax calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_sales_tax_starter');
  if(!is_array($data)||!config('rapidcalc_engines.sales-tax')){$this->error('Sales Tax configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if(in_array($existing->engine,['tax'],true)){$existing->engine='sales-tax';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='sales-tax'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Sales Tax Calculator created.':($upgraded?'Existing Sales Tax engine upgraded; text and publication state preserved.':'Existing Sales Tax page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
