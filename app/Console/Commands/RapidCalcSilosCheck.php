<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcSilos;
class RapidCalcSilosCheck extends Command {
 protected $signature='rapidcalc:silos-check';protected $description='Check category hub slugs for conflicts without changing calculator records';
 public function handle(): int {$collisions=RapidCalcPage::whereIn('slug',array_keys(RapidCalcSilos::CATEGORIES))->pluck('slug');if($collisions->isNotEmpty()){$this->error('Reserved category slugs already exist: '.$collisions->implode(', ').'. Resolve before deployment.');return self::FAILURE;}$this->info('No category slug collisions. Calculator URLs and database records are unchanged.');return self::SUCCESS;}
}
