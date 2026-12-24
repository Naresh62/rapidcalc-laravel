<?php
namespace App\Console\Commands;

use App\Models\RapidCalcPage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class RapidCalcOptimizeContent96 extends Command
{
    protected $signature = 'rapidcalc:optimize-content-v96
        {--dry-run : Report the proposed update without writing}
        {--only= : Comma-separated slugs or engine keys}
        {--replace-edited : Also replace the content fields of edited target pages, after backup}
        {--restore= : Restore a backup created by this command; later edits are protected}';
    protected $description = 'Improve V90–V95 content for 30 calculators with backups; preserve URLs, engines, titles and publication states';
    private const FIELDS = ['sections', 'seo_title', 'seo_description', 'description'];

    private function content(RapidCalcPage $page): array
    {
        $data = [];
        foreach (self::FIELDS as $key) {
            $value = $page->getAttribute($key);
            if ($key === 'sections' && is_string($value)) {
                $value = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
            }
            $data[$key] = $value;
        }
        return $data;
    }
    private function canonical($value)
    {
        if (!is_array($value)) return $value;
        if (!array_is_list($value)) ksort($value);
        foreach ($value as $key => $item) $value[$key] = $this->canonical($item);
        return $value;
    }
    private function same(array $left, array $right): bool
    {
        return $this->canonical($left) === $this->canonical($right);
    }
    private function select(array $items): array
    {
        $option = trim((string) $this->option('only'));
        if ($option === '') return $items;
        $wanted = array_values(array_filter(array_map('trim', explode(',', $option))));
        $known = [];
        foreach ($items as $item) { $known[] = $item['slug']; $known[] = $item['engine']; }
        foreach ($wanted as $key) if (!in_array($key, $known, true)) throw new RuntimeException('Unknown selector: '.$key);
        return array_values(array_filter($items, fn ($item) => in_array($item['slug'], $wanted, true) || in_array($item['engine'], $wanted, true)));
    }
    public function handle(): int
    {
        try {
            if ($this->option('restore')) return $this->restoreContent((string) $this->option('restore'));
            $bundle = config('rapidcalc_content96');
            if (!is_array($bundle) || ($bundle['version'] ?? '') !== 'V96' || count($bundle['items'] ?? []) !== 30) {
                throw new RuntimeException('V96 content configuration missing or incomplete. Run optimize:clear.');
            }
            $items = $this->select($bundle['items']);
            $backupPath = null; $updated = 0; $skipped = 0;
            DB::transaction(function () use ($items, &$backupPath, &$updated, &$skipped) {
                $plan = []; $rows = [];
                foreach ($items as $item) {
                    $page = RapidCalcPage::where('slug', $item['slug'])->lockForUpdate()->first();
                    if (!$page) { $this->warn('MISSING: '.$item['slug'].' — no page created'); $skipped++; continue; }
                    if ($page->engine !== $item['engine']) { $this->warn('ENGINE MISMATCH: '.$item['slug'].' — preserved'); $skipped++; continue; }
                    $before = $this->content($page);
                    if ($this->same($before, $item['after'])) { $rows[] = [$item['slug'], 'Already V96']; continue; }
                    $edited = !$this->same($before, $item['before']);
                    if ($edited && !$this->option('replace-edited')) {
                        $rows[] = [$item['slug'], 'Custom content preserved']; $skipped++; continue;
                    }
                    $plan[] = ['page' => $page, 'before' => $before, 'after' => $item['after']];
                    $rows[] = [$item['slug'], $edited ? 'Update edited content (explicit option)' : 'Update known starter content'];
                }
                $this->table(['Calculator slug', 'Action'], $rows);
                if ($this->option('dry-run')) { $this->info('Dry run: '.$this->countPlan($plan).' page(s) would change. No files or records written.'); return; }
                if (!$plan) { $this->info('No content changes required.'); return; }
                $records = [];
                foreach ($plan as $entry) {
                    $page = $entry['page'];
                    $records[] = ['id' => $page->getKey(), 'slug' => $page->slug, 'engine' => $page->engine,
                        'before' => $entry['before'], 'after' => $entry['after']];
                }
                $directory = storage_path('app/rapidcalc-content-backups');
                File::ensureDirectoryExists($directory, 0700, true);
                $backupPath = $directory.'/v96-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(6)).'.json';
                $json = json_encode(['version'=>'V96', 'created_at'=>gmdate('c'), 'records'=>$records], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
                if (file_put_contents($backupPath, $json, LOCK_EX) === false) throw new RuntimeException('Backup could not be written. Database unchanged.');
                @chmod($backupPath, 0600);
                foreach ($plan as $entry) {
                    // Update content fields only. No title, URL, category, engine, publication or numeric-engine change.
                    $entry['page']->forceFill($entry['after'])->save();
                    $updated++;
                }
            });
            if ($backupPath) $this->line('Content backup: '.$backupPath);
            $this->info('V96: '.$updated.' page(s) updated; '.$skipped.' missing, edited or mismatched page(s) preserved.');
            if ($skipped) $this->line('Review the report. Use --only=engine for individual pages; --replace-edited explicitly replaces their content fields after backup.');
            return self::SUCCESS;
        } catch (\Throwable $e) { $this->error($e->getMessage()); return self::FAILURE; }
    }
    private function countPlan(array $plan): int { return count($plan); }

    private function restoreContent(string $path): int
    {
        if ($this->option('only') || $this->option('replace-edited')) throw new RuntimeException('Do not combine --restore with --only or --replace-edited.');
        if (!is_file($path)) throw new RuntimeException('Backup file not found.');
        $backup = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        if (($backup['version'] ?? '') !== 'V96' || !is_array($backup['records'] ?? null) || count($backup['records']) > 30) throw new RuntimeException('Not a V96 content backup.');
        $restored = 0;
        DB::transaction(function () use ($backup, &$restored) {
            $plan = []; $seen = [];
            foreach ($backup['records'] as $record) {
                if (!isset($record['id'], $record['slug'], $record['engine'], $record['before'], $record['after']) || isset($seen[$record['id']])) throw new RuntimeException('Invalid or duplicated backup record.');
                $seen[$record['id']] = true;
                if (array_diff(array_keys($record['before']), self::FIELDS) || array_diff(self::FIELDS, array_keys($record['before'])) || array_diff(array_keys($record['after']), self::FIELDS) || array_diff(self::FIELDS, array_keys($record['after']))) throw new RuntimeException('Backup contains unexpected fields.');
                $page = RapidCalcPage::whereKey($record['id'])->lockForUpdate()->first();
                if (!$page || $page->slug !== $record['slug'] || $page->engine !== $record['engine']) throw new RuntimeException('Restore identity mismatch; nothing restored.');
                $current = $this->content($page);
                if ($this->same($current, $record['before'])) continue;
                if (!$this->same($current, $record['after'])) throw new RuntimeException('Later content edits detected for '.$page->slug.'; nothing restored.');
                $plan[] = [$page, $record['before']];
            }
            if ($this->option('dry-run')) { $this->info('Restore dry run: '.count($plan).' page(s); no records changed.'); return; }
            foreach ($plan as [$page, $before]) { $page->forceFill($before)->save(); $restored++; }
        });
        $this->info('Restored '.$restored.' page(s) of content. Identity and publication fields preserved.');
        return self::SUCCESS;
    }
}
