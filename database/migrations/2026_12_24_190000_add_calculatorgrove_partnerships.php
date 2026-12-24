<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::table('ad_settings',function(Blueprint $table){
            $table->boolean('sponsorships_enabled')->default(false);
        });
        Schema::create('calculatorgrove_brands',function(Blueprint $table){
            $table->id();
            $table->string('name',120);
            $table->string('website',2048)->nullable();
            $table->string('contact_email',254)->nullable();
            $table->boolean('enabled')->default(false);
            $table->unsignedInteger('revision')->default(1);
            $table->timestamps();
        });
        Schema::create('calculatorgrove_campaigns',function(Blueprint $table){
            $table->id();
            $table->foreignId('brand_id')->constrained('calculatorgrove_brands')->restrictOnDelete();
            $table->string('name',120);
            $table->string('headline',160);
            $table->string('description',300)->nullable();
            $table->string('cta',48)->default('Learn more');
            $table->string('target_url',2048);
            $table->string('creative_type',16)->default('card');
            $table->string('image_alt',200)->nullable();
            $table->string('desktop_image',140)->nullable();
            $table->unsignedSmallInteger('desktop_width')->nullable();
            $table->unsignedSmallInteger('desktop_height')->nullable();
            $table->string('mobile_image',140)->nullable();
            $table->unsignedSmallInteger('mobile_width')->nullable();
            $table->unsignedSmallInteger('mobile_height')->nullable();
            $table->json('placements');
            $table->string('scope_type',20)->default('all');
            $table->string('scope_value',180)->nullable();
            $table->string('devices',16)->default('both');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unsignedSmallInteger('priority')->default(10);
            $table->boolean('enabled')->default(false);
            $table->unsignedInteger('revision')->default(1);
            $table->timestamps();
            $table->index(['enabled','starts_on','ends_on'],'cg_campaign_schedule_idx');
        });
    }
    public function down(): void {
        if(DB::table('calculatorgrove_campaigns')->exists()||DB::table('calculatorgrove_brands')->exists()
            ||DB::table('ad_settings')->where('sponsorships_enabled',true)->exists())
            throw new \RuntimeException('Rollback blocked: sponsorship data exists. Disable delivery and restore a verified backup if needed.');
        Schema::dropIfExists('calculatorgrove_campaigns');
        Schema::dropIfExists('calculatorgrove_brands');
        Schema::table('ad_settings',fn(Blueprint $table)=>$table->dropColumn('sponsorships_enabled'));
    }
};
