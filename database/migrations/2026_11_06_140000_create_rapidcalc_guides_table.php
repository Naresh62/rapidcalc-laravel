<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {Schema::create('rapidcalc_guides',function(Blueprint $t){
  $t->id();$t->string('slug',160)->unique();$t->string('title',200);$t->text('excerpt');
  $t->string('seo_title');$t->text('seo_description');$t->json('sections');
  $t->string('author_name')->nullable();$t->json('sources')->nullable();
  $t->foreignId('related_calculator_id')->nullable()->constrained('rapidcalc_pages')->nullOnDelete();
  $t->boolean('published')->default(false);$t->timestamp('published_at')->nullable();$t->timestamps();
 });}
 public function down(): void {Schema::dropIfExists('rapidcalc_guides');}
};
