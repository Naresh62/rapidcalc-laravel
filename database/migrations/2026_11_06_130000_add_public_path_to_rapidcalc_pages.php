<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::table('rapidcalc_pages',fn(Blueprint $table)=>$table->string('public_path')->nullable()->unique());
  DB::table('rapidcalc_pages')->where('slug','ratio-calculator')->update(['public_path'=>'/utility/ratio-calculator/']);
 }
 public function down(): void {
  Schema::table('rapidcalc_pages',function(Blueprint $table){$table->dropUnique(['public_path']);$table->dropColumn('public_path');});
 }
};
