<?php
namespace App\Console\Commands;

use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class CalculatorGroveInstallBulk extends Command
{
    protected $signature = 'rapidcalc:install-bulk {batch : Approved numeric batch identifier} {--dry-run : Check definitions and database conflicts without writes} {--publish : Publish only newly created pages}';
    protected $description = 'Install approved calculator batches, preserving existing pages and publication state';

    public function handle(): int
    {
        $batch = (string)$this->argument('batch');
        if (!preg_match('/^[0-9]{1,6}$/D', $batch)) {
            $this->error('Invalid batch identifier.');
            return self::FAILURE;
        }
        $engines = config('rapidcalc_factory_v'.$batch);
        if (!is_array($engines) || !count($engines) || count($engines) !== count(array_unique($engines))) {
            $this->error('Missing or invalid approved batch.');
            return self::FAILURE;
        }
        $data = [];
        $slugs = [];
        foreach ($engines as $engine) {
            if (!is_string($engine) || !preg_match('/^[a-z][a-z0-9]+$/D', $engine)) {
                $this->error('Invalid engine identifier.');
                return self::FAILURE;
            }
            $item = config('rapidcalc_'.$engine.'_starter');
            if (!is_array($item) || ($item['engine'] ?? null) !== $engine || !config('rapidcalc_engines.'.$engine)
                || !isset($item['slug'], $item['category'], $item['sections'], $item['title'])
                || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $item['slug'])
                || isset($slugs[$item['slug']])) {
                $this->error('Invalid or duplicate page definition: '.$engine);
                return self::FAILURE;
            }
            $slugs[$item['slug']] = true;
            $data[] = $item;
        }
        try {
            $dry = (bool)$this->option('dry-run');
            $results = DB::transaction(function () use ($data, $dry) {
                $existing = [];
                // All conflicts are checked before any page is inserted.
                foreach ($data as $item) {
                    $page = RapidCalcPage::where('slug', $item['slug'])->lockForUpdate()->first();
                    if ($page && $page->engine !== $item['engine']) {
                        throw new RuntimeException('Slug already belongs to another engine: '.$item['slug']);
                    }
                    if (RapidCalcPage::where('engine', $item['engine'])->where('slug','!=',$item['slug'])->exists()) {
                        throw new RuntimeException('Engine already belongs to a different page: '.$item['engine']);
                    }
                    $existing[$item['engine']] = $page;
                }
                $results = [];
                foreach ($data as $item) {
                    $page = $existing[$item['engine']];
                    if ($page) {
                        $results[] = 'Preserved: '.$page->title.' ('.($page->published?'published':'draft').')';
                        continue;
                    }
                    if (!$dry) {
                        $page = new RapidCalcPage;
                        $page->forceFill([...$item,
                            'public_path'=>RapidCalcUrl::path($item['category'],$item['slug']),
                            'published'=>(bool)$this->option('publish')
                        ])->save();
                    }
                    $results[] = ($dry?'Would create: ':'Created: ').$item['title'].' ('.($this->option('publish')?'published':'draft').')';
                }
                return $results;
            });
            foreach ($results as $message) $this->line($message);
            $this->line('Registry engines: '.count(config('rapidcalc_engines',[])).'; database pages: '.RapidCalcPage::count());
            return self::SUCCESS;
        } catch (Throwable $error) {
            $this->error('Batch failed: '.$error->getMessage());
            return self::FAILURE;
        }
    }
}
