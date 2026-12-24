<?php
namespace App\Console\Commands;

use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class CalculatorGroveQualityFixV1481 extends Command
{
    protected $signature = 'rapidcalc:quality-fix-v1481 {--dry-run : Report applicable changes without writing}';
    protected $description = 'Update unchanged V148 guide sections only; preserve custom edits and publication state';

    public function handle(): int
    {
        $changes = config('rapidcalc_quality_fix_v1481');
        if (!is_array($changes) || !count($changes)) {
            $this->error('V148.1 content patch is missing. Clear config cache.');
            return self::FAILURE;
        }
        $dry = (bool)$this->option('dry-run');
        try {
            $messages = DB::transaction(function () use ($changes, $dry) {
                $messages = [];
                foreach ($changes as $engine => $item) {
                    $page = RapidCalcPage::where('engine',$engine)->where('slug',$item['slug'])->lockForUpdate()->first();
                    if (!$page) {
                        $messages[] = 'Not found (skipped): '.$item['slug'];
                        continue;
                    }
                    $sections = $page->sections;
                    if (!is_array($sections)) throw new RuntimeException('Unexpected sections type: '.$item['slug']);
                    $changed = false;
                    foreach ($item['replacements'] as $replacement) {
                        $matching = array_keys(array_filter($sections, fn($section) => is_array($section) && ($section['heading'] ?? null) === $replacement['before']['heading']));
                        if (count($matching) !== 1) {
                            $messages[] = 'Missing or duplicate section (preserved): '.$item['slug'].' — '.$replacement['before']['heading'];
                            continue;
                        }
                        $index = $matching[0];
                        $section = $sections[$index];
                        if (($section['body'] ?? null) === $replacement['after']['body']) continue;
                        if (($section['body'] ?? null) !== $replacement['before']['body']) {
                            $messages[] = 'Custom content (preserved): '.$item['slug'].' — '.$replacement['before']['heading'];
                            continue;
                        }
                        // Save only the patched body; keep the heading and any custom metadata.
                        $sections[$index]['body'] = $replacement['after']['body'];
                        $changed = true;
                    }
                    if ($changed && !$dry) {
                        $page->forceFill(['sections'=>$sections])->save();
                    }
                    $messages[] = ($changed?($dry?'Would update: ':'Updated: '):'Unchanged: ').$item['slug'].' ('.($page->published?'published':'draft').')';
                }
                return $messages;
            });
            foreach ($messages as $message) $this->line($message);
            return self::SUCCESS;
        } catch (Throwable $error) {
            $this->error('Content patch failed: '.$error->getMessage());
            return self::FAILURE;
        }
    }
}
