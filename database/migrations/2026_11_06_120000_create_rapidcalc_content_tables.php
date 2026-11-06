<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', fn (Blueprint $table) => $table->boolean('is_rapidcalc_admin')->default(false));
  Schema::create('rapidcalc_pages', function (Blueprint $table) {
   $table->id(); $table->string('slug')->unique(); $table->string('category');
   $table->string('engine'); $table->string('title'); $table->text('description');
   $table->string('seo_title'); $table->text('seo_description');
   $table->json('sections'); $table->boolean('published')->default(false); $table->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('rapidcalc_pages');
  Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_rapidcalc_admin'));
 }
};
