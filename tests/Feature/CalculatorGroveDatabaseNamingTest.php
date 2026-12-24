<?php

namespace Tests\Feature;

use App\Models\CalculatorGrovePost;
use App\Models\RapidCalcAd;
use App\Models\RapidCalcAdSetting;
use App\Models\RapidCalcGuide;
use App\Models\RapidCalcPage;
use App\Models\RapidCalcSupportMessage;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CalculatorGroveDatabaseNamingTest extends TestCase
{
    use RefreshDatabase;

    private const TABLES = [
        'rapidcalc_pages' => 'pages',
        'rapidcalc_guides' => 'guides',
        'rapidcalc_ad_settings' => 'ad_settings',
        'rapidcalc_ads' => 'ads',
        'rapidcalc_support_messages' => 'support_messages',
    ];

    private function migration(): object
    {
        return require database_path('migrations/2026_12_24_103000_remove_rapidcalc_table_prefixes.php');
    }

    public function test_fresh_migration_and_models_use_unprefixed_names(): void
    {
        foreach (self::TABLES as $old => $new) {
            $this->assertFalse(Schema::hasTable($old));
            $this->assertTrue(Schema::hasTable($new));
        }

        $this->assertSame('pages', (new RapidCalcPage)->getTable());
        $this->assertSame('guides', (new RapidCalcGuide)->getTable());
        $this->assertSame('ads', (new RapidCalcAd)->getTable());
        $this->assertSame('ad_settings', (new RapidCalcAdSetting)->getTable());
        $this->assertSame('support_messages', (new RapidCalcSupportMessage)->getTable());
        $this->assertDatabaseHas('ad_settings', ['id' => 1, 'enabled' => false]);
    }

    public function test_rollback_and_upgrade_preserve_rows_ids_and_relations(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Round-trip DDL test requires an isolated SQLite database.');
        }
        $pageId = DB::table('pages')->insertGetId([
            'slug' => 'v156-test', 'category' => 'math', 'engine' => 'ratio', 'title' => 'Keep calculator',
            'description' => 'Example', 'seo_title' => 'Example', 'seo_description' => 'Example',
            'sections' => '[]', 'published' => true, 'public_path' => '/v156-test/',
        ]);
        $guideId = DB::table('guides')->insertGetId([
            'slug' => 'v156-guide', 'title' => 'Keep guide', 'excerpt' => 'Example', 'seo_title' => 'Example',
            'seo_description' => 'Example', 'sections' => '[]', 'related_calculator_id' => $pageId, 'published' => true,
        ]);
        $postId = DB::table('calculatorgrove_posts')->insertGetId([
            'slug' => 'v156-post', 'title' => 'Keep post', 'excerpt' => 'Example', 'body' => 'Example',
            'seo_title' => 'Example', 'seo_description' => 'Example', 'related_calculator_id' => $pageId, 'published' => true,
        ]);
        DB::table('ads')->insert(['name' => 'Keep ad', 'placement' => 'home_after', 'provider' => 'banner']);
        DB::table('ad_settings')->where('id', 1)->update(['publisher_id' => 'ca-pub-1234567890123456']);
        DB::table('support_messages')->insert([
            'reference' => 'e8b44451-106d-47d0-96c2-4cddd335be11', 'kind' => 'contact', 'name' => 'Example',
            'subject' => 'Keep support', 'message' => 'Example',
        ]);
        $before = [];
        foreach ([...array_values(self::TABLES), 'calculatorgrove_posts'] as $table) {
            $before[$table] = DB::table($table)->orderBy('id')->get()->toJson();
        }
        $migration = $this->migration();
        $migration->down();
        foreach (self::TABLES as $old => $new) {
            $this->assertFalse(Schema::hasTable($new));
            $this->assertSame($before[$new], DB::table($old)->orderBy('id')->get()->toJson());
        }
        $migration->up();
        foreach ($before as $table => $rows) {
            $this->assertSame($rows, DB::table($table)->orderBy('id')->get()->toJson());
        }
        $this->assertSame($pageId, RapidCalcGuide::findOrFail($guideId)->calculator->id);
        $this->assertSame($pageId, CalculatorGrovePost::findOrFail($postId)->calculator->id);
        DB::table('pages')->where('id', $pageId)->delete();
        $this->assertNull(RapidCalcGuide::findOrFail($guideId)->related_calculator_id);
        $this->assertNull(CalculatorGrovePost::findOrFail($postId)->related_calculator_id);
    }

    public function test_collision_stops_before_any_table_is_renamed(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Collision DDL test requires an isolated SQLite database.');
        }
        Schema::create('rapidcalc_support_messages', fn (Blueprint $table) => $table->id());
        try {
            $this->migration()->down();
            $this->fail('Expected migration to reject the existing destination table.');
        } catch (\RuntimeException $error) {
            $this->assertStringContainsString('V156 stopped', $error->getMessage());
            foreach (self::TABLES as $new) {
                $this->assertTrue(Schema::hasTable($new));
            }
        } finally {
            Schema::dropIfExists('rapidcalc_support_messages');
        }
    }
}
