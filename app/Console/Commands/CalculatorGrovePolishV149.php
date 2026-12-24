<?php
namespace App\Console\Commands;

use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class CalculatorGrovePolishV149 extends Command
{
    protected $signature = 'rapidcalc:polish-v149 {--dry-run : Report exact-match acronym updates without writing}';
    protected $description = 'Correct acronym casing in unmodified V149 content without replacing custom content';

    public function handle(): int
    {
        $dry = (bool)$this->option('dry-run');
        try {
            $out = DB::transaction(function () use ($dry) {
                $messages = [];
                foreach (config('rapidcalc_v150_polish_v149', []) as $engine => $patch) {
                    $page = RapidCalcPage::where('slug', $patch['slug'])->where('engine', $engine)->lockForUpdate()->first();
                    if (!$page) {
                        $messages[] = 'Skipped missing: '.$engine;
                        continue;
                    }
                    $sections = $page->sections;
                    if (!is_array($sections)) {
                        $messages[] = 'Skipped custom sections: '.$engine;
                        continue;
                    }
                    $changed = 0;
                    $skipped = 0;
                    foreach ($patch['changes'] as $change) {
                        $i = $change['index'];
                        $k = $change['key'];
                        $current = $sections[$i][$k] ?? null;
                        if ($current === $change['after']) continue;
                        if ($current !== $change['before']) {
                            $skipped++;
                            continue;
                        }
                        $sections[$i][$k] = $change['after'];
                        $changed++;
                    }
                    if ($changed && !$dry) $page->forceFill(['sections' => $sections])->save();
                    $messages[] = $engine.': '.($dry ? 'would update ' : 'updated ').$changed.' exact-match strings; skipped '.$skipped.' customized strings.';
                }
                return $messages;
            });
            foreach ($out as $line) $this->line($line);
            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }
}
