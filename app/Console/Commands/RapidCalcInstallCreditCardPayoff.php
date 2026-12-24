<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallCreditCardPayoff extends Command {
 protected $signature='rapidcalc:install-credit-card-payoff {--publish : Publish a newly created page}';
 protected $description='Install Credit Card Payoff calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_credit_card_payoff_starter');
  if(!is_array($data)||!config('rapidcalc_engines.credit-card-payoff')){$this->error('Credit Card Payoff configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if(in_array($existing->engine,['credit-card'],true)){$existing->engine='credit-card-payoff';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='credit-card-payoff'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Credit Card Payoff Calculator created.':($upgraded?'Existing Credit Card Payoff engine upgraded; text and publication state preserved.':'Existing Credit Card Payoff page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
