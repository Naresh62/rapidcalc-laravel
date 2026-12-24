<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\RapidCalcPage;
class RapidCalcSupportCheck extends Command {
 protected $signature='rapidcalc:support-check';
 protected $description='Check support URL collisions before exposing public support forms';
 public function handle(): int {$slugs=RapidCalcPage::whereIn('slug',['contact-us','report-a-bug'])->pluck('slug');if($slugs->isNotEmpty()){$this->error('Reserved support slugs already used by calculator records: '.$slugs->implode(', ').'. Resolve those records before deploying this patch.');return self::FAILURE;}$this->info('No support URL collisions.');return self::SUCCESS;}
}
