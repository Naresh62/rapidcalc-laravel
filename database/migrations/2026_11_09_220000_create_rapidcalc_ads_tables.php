<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::create('rapidcalc_ad_settings',function(Blueprint $t){$t->id();$t->boolean('enabled')->default(false);$t->string('publisher_id',32)->nullable();$t->string('consent_mode',16)->default('event');$t->timestamps();});
  DB::table('rapidcalc_ad_settings')->insert(['id'=>1,'enabled'=>false,'consent_mode'=>'event','created_at'=>now(),'updated_at'=>now()]);
  Schema::create('rapidcalc_ads',function(Blueprint $t){$t->id();$t->string('name',120);$t->string('placement',40)->unique();$t->string('provider',20);$t->boolean('enabled')->default(false);$t->string('devices',16)->default('both');$t->string('slot_id',32)->nullable();$t->text('image_url')->nullable();$t->text('target_url')->nullable();$t->text('code')->nullable();$t->unsignedSmallInteger('mobile_height')->default(250);$t->unsignedSmallInteger('desktop_height')->default(280);$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('rapidcalc_ads');Schema::dropIfExists('rapidcalc_ad_settings');}
};
