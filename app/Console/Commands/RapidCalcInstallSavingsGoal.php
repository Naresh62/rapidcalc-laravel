<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class RapidCalcInstallSavingsGoal extends Command {
 protected $signature='rapidcalc:install-savings-goal {--publish : Publish a newly created page}';
 protected $description='Install Savings Goal calculator while preserving existing page content';
 public function handle(): int {
  $data=config('rapidcalc_savings_goal_starter');
  if(!is_array($data)||!config('rapidcalc_engines.savings-goal')){$this->error('Savings Goal configuration missing. Run optimize:clear.');return self::FAILURE;}
  $created=false;$upgraded=false;
  $page=DB::transaction(function()use($data,&$created,&$upgraded){
   $existing=RapidCalcPage::where('slug',$data['slug'])->lockForUpdate()->first();
   if($existing){if(in_array($existing->engine,['savings'],true)){$existing->engine='savings-goal';$existing->save();$upgraded=true;}return $existing;}
   $page=new RapidCalcPage;$page->forceFill([...$data,'public_path'=>RapidCalcUrl::path($data['category'],$data['slug']),'published'=>(bool)$this->option('publish')])->save();$created=true;return $page;
  });
  if($page->engine!=='savings-goal'){$this->error('This slug belongs to another engine. Existing page preserved.');return self::FAILURE;}
  $this->info($created?'Savings Goal Calculator created.':($upgraded?'Existing Savings Goal engine upgraded; text and publication state preserved.':'Existing Savings Goal page preserved.'));
  $this->line('Status: '.($page->published?'Published':'Draft'));$this->line('URL: '.RapidCalcUrl::page($page));return self::SUCCESS;
 }
}
