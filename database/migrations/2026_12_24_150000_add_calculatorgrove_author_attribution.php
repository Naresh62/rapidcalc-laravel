<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'users' => ['public_author_name','public_author_slug','public_author_bio'],
        'calculatorgrove_posts' => ['author_user_id','reviewed_by_user_id','reviewed_by_name','reviewed_at'],
        'guides' => ['author_user_id','reviewed_by_user_id','reviewed_by_name','reviewed_at'],
    ];

    public function up(): void
    {
        // V156 must have completed. A partial migration is not silently repaired.
        if (Schema::hasTable('rapidcalc_guides') || Schema::hasTable('rapidcalc_pages') || !Schema::hasTable('pages')) {
            throw new RuntimeException('V159 requires completed V156 table names.');
        }
        foreach (self::COLUMNS as $table => $columns) {
            if (!Schema::hasTable($table)) throw new RuntimeException('V159 required table is missing.');
            foreach ($columns as $column) {
                if (Schema::hasColumn($table,$column)) throw new RuntimeException('V159 author columns already or partially exist. Inspect migration status; do not drop data.');
            }
        }
        Schema::table('users', function (Blueprint $table) {
            $table->string('public_author_name',120)->nullable();
            $table->string('public_author_slug',100)->nullable()->unique('users_public_author_slug_unique');
            $table->text('public_author_bio')->nullable();
        });
        foreach (['calculatorgrove_posts','guides'] as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                // Nullable identity references deliberately retain the independent public name snapshot.
                // No user deletion route exists; if an account is removed elsewhere its historical byline is retained.
                $table->unsignedBigInteger('author_user_id')->nullable()->index($name.'_author_user_index');
                $table->unsignedBigInteger('reviewed_by_user_id')->nullable();
                $table->string('reviewed_by_name',120)->nullable();
                $table->timestamp('reviewed_at')->nullable();
            });
        }
        // No existing rows, article states, roles, titles or timestamps are rewritten.
    }

    public function down(): void
    {
        if (DB::table('users')->where('admin_role','author')->exists()) throw new RuntimeException('V159 rollback refused: Author accounts exist.');
        foreach (self::COLUMNS as $table=>$columns) {
            foreach ($columns as $column) {
                if (!Schema::hasColumn($table,$column) || DB::table($table)->whereNotNull($column)->exists()) {
                    throw new RuntimeException('V159 rollback refused: author data exists or schema is incomplete. Restore a verified backup to undo.');
                }
            }
        }
        foreach (['calculatorgrove_posts','guides'] as $name) {
            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropIndex($name.'_author_user_index');
                $table->dropColumn(self::COLUMNS[$name]);
            });
        }
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_public_author_slug_unique');
            $table->dropColumn(self::COLUMNS['users']);
        });
    }
};
