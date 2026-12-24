<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // MySQL DDL auto-commits. Use ONE multi-table RENAME statement instead.
    public $withinTransaction = false;

    private const TABLES = [
        'rapidcalc_pages' => 'pages',
        'rapidcalc_guides' => 'guides',
        'rapidcalc_ad_settings' => 'ad_settings',
        'rapidcalc_ads' => 'ads',
        'rapidcalc_support_messages' => 'support_messages',
    ];

    public function up(): void
    {
        $this->rename(self::TABLES);
    }

    public function down(): void
    {
        $this->rename(array_flip(self::TABLES));
    }

    private function rename(array $tables): void
    {
        $db = DB::connection($this->getConnection());
        $schema = $db->getSchemaBuilder();
        $driver = $db->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            throw new RuntimeException("V156 unsupported database driver: {$driver}");
        }

        // Never overwrite, merge or drop anything; validate every pair before any DDL.
        foreach ($tables as $from => $to) {
            if (! $schema->hasTable($from) || $schema->hasTable($to)) {
                throw new RuntimeException("V156 stopped: expected source {$from} and unused destination {$to}. Inspect schema and migration history; do not drop either table.");
            }
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $grammar = $db->getQueryGrammar();
            $pairs = [];
            foreach ($tables as $from => $to) {
                $pairs[] = $grammar->wrapTable($from).' TO '.$grammar->wrapTable($to);
            }
            $db->statement('RENAME TABLE '.implode(', ', $pairs));

            return;
        }

        // SQLite >=3.26 propagates table renames to foreign keys with legacy mode off.
        // Keep foreign key enforcement on; never drop or recreate tables.
        $version = $db->selectOne('SELECT sqlite_version() AS version')->version;
        $foreignKeys = $db->selectOne('PRAGMA foreign_keys')->foreign_keys;
        $legacy = $db->selectOne('PRAGMA legacy_alter_table')->legacy_alter_table;
        if (version_compare((string) $version, '3.26.0', '<') || (int) $foreignKeys !== 1 || (int) $legacy !== 0) {
            throw new RuntimeException('V156 requires SQLite >=3.26 with foreign_keys=ON and legacy_alter_table=OFF.');
        }

        $db->transaction(function () use ($schema, $tables, $db): void {
            foreach ($tables as $from => $to) {
                $schema->rename($from, $to);
            }
            if ($db->select('PRAGMA foreign_key_check') !== []) {
                throw new RuntimeException('V156 foreign key check failed; SQLite renames rolled back.');
            }
        });
    }
};
