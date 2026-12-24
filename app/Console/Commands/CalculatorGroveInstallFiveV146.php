<?php
namespace App\Console\Commands;
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class CalculatorGroveInstallFiveV146 extends Command
{
    protected $signature = 'rapidcalc:install-five-v146 {--publish : Publish only newly created pages}';
    protected $description = 'Install five CalculatorGrove calculators without overwriting content or publication state';
    public function handle(): int
    {
        $engines = ['interestcoverageratio','poissonprobability','momentofinertiaconvert','newtongravitation','plastervolume'];
        $data = [];
        foreach ($engines as $engine) {
            $item = config('rapidcalc_'.$engine.'_starter');
            if (!is_array($item) || ($item['engine'] ?? null) !== $engine || !config('rapidcalc_engines.'.$engine)) {
                $this->error('Missing or incorrect definition for '.$engine.'. Run php artisan optimize:clear.');
                return self::FAILURE;
            }
            $data[] = $item;
        }
        try {
            $results = DB::transaction(function () use ($data) {
                $existing = [];
                foreach ($data as $item) {
                    $page = RapidCalcPage::where('slug',$item['slug'])->lockForUpdate()->first();
                    if ($page && $page->engine !== $item['engine']) {
                        throw new RuntimeException('Slug belongs to another engine: '.$item['slug']);
                    }
                    if (!$page && RapidCalcPage::where('engine',$item['engine'])->exists()) {
                        throw new RuntimeException('Calculator engine already belongs to a different page: '.$item['engine']);
                    }
                    $existing[$item['engine']] = $page;
                }
                $results = [];
                foreach ($data as $item) {
                    $page = $existing[$item['engine']];
                    $created = !$page;
                    if ($created) {
                        $page = new RapidCalcPage;
                        $page->forceFill([...$item,
                            'public_path'=>RapidCalcUrl::path($item['category'],$item['slug']),
                            'published'=>(bool)$this->option('publish')
                        ])->save();
                    }
                    $results[] = [$page,$created];
                }
                return $results;
            });
            foreach ($results as [$page,$created]) {
                $this->line(($created?'Created: ':'Preserved: ').$page->title.' — '.($page->published?'Published':'Draft'));
                $this->line(RapidCalcUrl::page($page));
            }
            return self::SUCCESS;
        } catch (Throwable $error) {
            $this->error('No batch pages were committed if the transaction failed: '.$error->getMessage());
            return self::FAILURE;
        }
    }
}
