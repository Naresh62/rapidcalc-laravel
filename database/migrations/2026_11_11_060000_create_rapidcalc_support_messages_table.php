<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {Schema::create('rapidcalc_support_messages',function(Blueprint $t){$t->id();$t->uuid('reference')->unique();$t->string('kind',20);$t->string('name',100);$t->string('email',254)->nullable();$t->string('subject',160);$t->string('page_path',500)->nullable();$t->text('message');$t->text('inputs')->nullable();$t->text('expected')->nullable();$t->text('actual')->nullable();$t->string('status',20)->default('new')->index();$t->timestamps();});}
 public function down(): void {Schema::dropIfExists('rapidcalc_support_messages');}
};
