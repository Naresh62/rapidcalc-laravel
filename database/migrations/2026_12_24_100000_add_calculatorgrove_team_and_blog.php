<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function(Blueprint $t){
            $t->string('admin_role',32)->nullable()->index();
            $t->boolean('admin_must_change_password')->default(false);
        });
        // Preserve existing administrator rights; production currently has one existing owner.
        DB::table('users')->where('is_rapidcalc_admin',true)->update(['admin_role'=>'owner']);
        Schema::create('calculatorgrove_posts',function(Blueprint $t){
            $t->id(); $t->string('slug',160)->unique(); $t->string('title',200);
            $t->text('excerpt'); $t->longText('body'); $t->string('seo_title',200); $t->text('seo_description');
            $t->string('author_name',180)->nullable();
            $t->foreignId('related_calculator_id')->nullable()->constrained('rapidcalc_pages')->nullOnDelete();
            $t->boolean('published')->default(false); $t->timestamp('published_at')->nullable();
            $t->timestamps(); $t->index(['published','published_at']);
        });
        Schema::create('calculatorgrove_activity',function(Blueprint $t){
            $t->id(); $t->unsignedBigInteger('actor_id')->index(); $t->string('action',64);
            $t->string('subject_type',48); $t->unsignedBigInteger('subject_id')->nullable(); $t->timestamp('created_at')->index();
        });
    }
    public function down(): void {
        if(DB::table('users')->whereNotNull('admin_role')->where('admin_role','!=','owner')->exists()
            ||DB::table('calculatorgrove_posts')->exists()||DB::table('calculatorgrove_activity')->exists()){
            throw new \RuntimeException('Rollback blocked: team accounts or blog/audit records exist. Disable team access and restore a verified backup instead.');
        }
        Schema::dropIfExists('calculatorgrove_activity');
        Schema::dropIfExists('calculatorgrove_posts');
        Schema::table('users', function(Blueprint $t){$t->dropIndex(['admin_role']);$t->dropColumn(['admin_role','admin_must_change_password']);});
    }
};
