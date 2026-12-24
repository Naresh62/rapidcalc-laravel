<?php
namespace Tests\Feature;

use App\Models\CalculatorGrovePost;
use App\Models\RapidCalcGuide;
use App\Models\User;
use App\Support\CalculatorGroveAuthors as Authors;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CalculatorGroveAuthorsTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $role, ?string $publicName=null): User
    {
        $user=User::factory()->create(['name'=>'Private Login Name','password'=>Hash::make('Owner-Password123!')]);
        $user->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>$role,'admin_must_change_password'=>false,
            ...Authors::profileValues(['public_author_name'=>$publicName,'public_author_bio'=>'Public contributor biography.'])])->save();
        return $user->fresh();
    }

    private function blog(string $slug, bool $published=false): array
    {
        return ['slug'=>$slug,'title'=>'Blog '.$slug,'excerpt'=>'An explanatory article.',
            'body'=>"## Example\n\nAdd the two numbers.",'seo_title'=>'Blog '.$slug,'seo_description'=>'A clear explanation.',
            'published'=>$published?1:0];
    }

    private function guide(string $slug, bool $published=false): array
    {
        return ['slug'=>$slug,'title'=>'Guide '.$slug,'excerpt'=>'An explanatory guide.',
            'sections'=>[['heading'=>'Worked example','body'=>'Add the two numbers.']],
            'seo_title'=>'Guide '.$slug,'seo_description'=>'A guide to calculations.','published'=>$published?1:0];
    }

    private function postRecord(string $slug): CalculatorGrovePost
    {
        return CalculatorGrovePost::where('slug',$slug)->firstOrFail();
    }

    private function guideRecord(string $slug): RapidCalcGuide
    {
        return RapidCalcGuide::where('slug',$slug)->firstOrFail();
    }

    public function test_legacy_blank_byline_renders_organization_without_database_rewrite(): void
    {
        $owner=$this->member('owner');
        $this->actingAs($owner)->post('/admin/blog',$this->blog('legacy-brand',true))->assertSessionHasNoErrors()->assertRedirect();
        $record=$this->postRecord('legacy-brand');
        $this->assertNull($record->author_name);
        $record->forceFill(['body'=>'An existing article.'])->save();
        $before=$record->fresh()->getRawOriginal('updated_at');
        $this->get('/blog/legacy-brand')->assertOk()->assertSee('By')->assertSee('CalculatorGrove');
        $meta=Authors::metadata($record);
        $this->assertSame('Organization',$meta['@type']);
        $this->assertSame('CalculatorGrove',$meta['name']);
        $this->assertSame($before,$record->fresh()->getRawOriginal('updated_at'));
        $this->assertNull($record->fresh()->author_name);
        $this->get('/authors/calculatorgrove')->assertOk()->assertSee($record->title);
        $record->forceFill(['author_name'=>'Existing historical byline'])->save();
        $this->get('/blog/legacy-brand')->assertOk()->assertSee('Existing historical byline');
        $this->assertArrayNotHasKey('url',Authors::metadata($record->fresh()));
    }

    public function test_owner_assigns_role_and_approved_profile_and_staff_cannot_edit_it(): void
    {
        $owner=$this->member('owner');
        $fields=['name'=>'Internal account','email'=>'private-team@example.test','role'=>'author',
            'password'=>'Temporary-Password123!','password_confirmation'=>'Temporary-Password123!'];
        $this->actingAs($owner)->post('/admin/users',$fields)->assertSessionHasErrors('public_author_name');
        $this->post('/admin/users',[...$fields,'public_author_name'=>'private-team@example.test'])->assertSessionHasErrors('public_author_name');
        $this->post('/admin/users',[...$fields,'public_author_name'=>'Public Writer','public_author_bio'=>'Writes educational articles.'])
            ->assertSessionHasNoErrors()->assertRedirect('/admin/users');
        $user=User::where('email',$fields['email'])->firstOrFail();
        $this->assertSame('author',$user->admin_role);
        $this->assertSame('Public Writer',$user->public_author_name);
        $this->assertNotEmpty($user->public_author_slug);
        $this->get('/authors/'.$user->public_author_slug)->assertNotFound();
        $user->forceFill(['admin_must_change_password'=>false])->save();
        $this->actingAs($user->fresh())->put('/admin/account/author-profile',['public_author_name'=>'Forged'])->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/pages/create')->assertForbidden();
    }

    public function test_author_can_publish_own_blog_and_public_profile_never_lists_drafts_or_login_details(): void
    {
        $author=$this->member('author','Alex Writer');
        $other=$this->member('author','Other Writer');
        $this->actingAs($other)->post('/admin/blog',$this->blog('other-private-blog'))->assertSessionHasNoErrors();
        $otherPost=$this->postRecord('other-private-blog');
        $this->actingAs($author)->post('/admin/blog',[...$this->blog('alex-public-blog',true),'author_name'=>'Forged admin','author_user_id'=>$other->id])->assertSessionHasNoErrors()->assertRedirect();
        $this->post('/admin/blog',$this->blog('alex-private-blog'))->assertSessionHasNoErrors()->assertRedirect();
        $post=$this->postRecord('alex-public-blog');
        $this->assertSame('Alex Writer',$post->author_name);
        $this->assertEquals($author->id,$post->author_user_id);
        $this->assertTrue($post->published);
        $this->assertSame('Person',Authors::metadata($post)['@type']);
        $this->get('/blog/alex-public-blog')->assertOk()->assertSee('Alex Writer')->assertDontSee($author->email)->assertDontSee('Private Login Name')->assertDontSee('Forged admin');
        $this->get('/authors/'.$author->public_author_slug)->assertOk()->assertSee($post->title)->assertDontSee('Blog alex-private-blog')->assertDontSee($author->email);
        $this->get('/blog/alex-private-blog')->assertNotFound();
        $this->get('/admin/blog')->assertOk()->assertSee($post->title)->assertDontSee($otherPost->title);
        $this->get('/admin/blog/'.$otherPost->id.'/edit')->assertForbidden();
        $this->get('/admin/blog/'.$otherPost->id.'/preview')->assertForbidden();
        $this->put('/admin/blog/'.$otherPost->id,[...$this->blog('other-private-blog',true),'updated_at'=>$otherPost->getRawOriginal('updated_at')])->assertForbidden();
        $this->put('/admin/blog/'.$post->id,[...$this->blog('alex-public-blog',true),'updated_at'=>$post->getRawOriginal('updated_at'),'author_assignment'=>(string)$other->id])->assertForbidden();
        $this->assertFalse($otherPost->fresh()->published);
    }

    public function test_author_guide_library_and_bulk_actions_are_scoped(): void
    {
        $author=$this->member('author','Guide Writer');
        $other=$this->member('author','Other Guide Writer');
        $this->actingAs($author)->post('/admin/guides',$this->guide('my-guide'))->assertSessionHasNoErrors()->assertRedirect();
        $this->actingAs($other)->post('/admin/guides',$this->guide('private-other-guide'))->assertSessionHasNoErrors()->assertRedirect();
        $a=$this->guideRecord('my-guide');
        $b=$this->guideRecord('private-other-guide');
        $this->actingAs($author)->get('/admin/guides')->assertOk()->assertSee($a->title)->assertDontSee($b->title);
        $this->get('/admin/guides/'.$b->id.'/preview')->assertForbidden();
        $this->get('/admin/guides/'.$b->id.'/edit')->assertForbidden();
        $this->put('/admin/guides/'.$b->id,[...$this->guide('private-other-guide',true),'updated_at'=>$b->getRawOriginal('updated_at')])->assertForbidden();
        $this->post('/admin/library/guides/bulk',['action'=>'publish','ids'=>[$a->id,$b->id],
            'versions'=>[$a->id=>$a->getRawOriginal('updated_at'),$b->id=>$b->getRawOriginal('updated_at')]])->assertForbidden();
        $this->assertFalse($a->fresh()->published);
        $this->assertFalse($b->fresh()->published);
        $this->post('/admin/library/guides/bulk',['action'=>'publish','ids'=>[$a->id],
            'versions'=>[$a->id=>$a->getRawOriginal('updated_at')]])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertTrue($a->fresh()->published);
        $this->assertSame('Guide Writer',$a->fresh()->author_name);
        $this->get('/guides/my-guide')->assertOk()->assertSee('Guide Writer');
    }

    public function test_editor_drafts_keep_original_author_after_manager_publishes_and_review_is_explicit(): void
    {
        $editor=$this->member('blog_editor','Draft Writer');
        $manager=$this->member('content_manager','Named Reviewer');
        $this->actingAs($editor)->post('/admin/blog',$this->blog('editor-blog',true))->assertForbidden();
        $this->post('/admin/blog',$this->blog('editor-blog'))->assertSessionHasNoErrors()->assertRedirect();
        $post=$this->postRecord('editor-blog');
        $this->assertNull($post->reviewed_by_name);
        $this->actingAs($manager)->put('/admin/blog/'.$post->id,[...$this->blog('editor-blog',true),
            'author_name'=>'Named Reviewer','updated_at'=>$post->getRawOriginal('updated_at'),'confirm_review'=>1])
            ->assertSessionHasNoErrors()->assertRedirect();
        $post->refresh();
        $this->assertSame('Draft Writer',$post->author_name);
        $this->assertEquals($editor->id,$post->author_user_id);
        $this->assertSame('Named Reviewer',$post->reviewed_by_name);
        $this->assertNotNull($post->reviewed_at);
        $this->get('/blog/editor-blog')->assertOk()->assertSee('Draft Writer')->assertSee('Reviewed by Named Reviewer');
        $this->put('/admin/blog/'.$post->id,[...$this->blog('editor-blog',true),'body'=>'Edited after review.',
            'updated_at'=>$post->getRawOriginal('updated_at')])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertNull($post->fresh()->reviewed_by_name);
        $this->assertSame('Draft Writer',$post->fresh()->author_name);
    }

    public function test_owner_reassigns_attribution_and_author_cannot_edit_after_reassignment(): void
    {
        $owner=$this->member('owner');
        $author=$this->member('author','Assigned Author');
        $this->actingAs($owner)->post('/admin/blog',[...$this->blog('assigned-blog'),'author_assignment'=>(string)$author->id])->assertSessionHasNoErrors()->assertRedirect();
        $post=$this->postRecord('assigned-blog');
        $this->assertEquals($author->id,$post->author_user_id);
        $this->actingAs($author)->get('/admin/blog/'.$post->id.'/edit')->assertOk();
        $this->actingAs($owner)->put('/admin/blog/'.$post->id,[...$this->blog('assigned-blog'),
            'author_assignment'=>'brand','updated_at'=>$post->getRawOriginal('updated_at')])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertNull($post->fresh()->author_user_id);
        $this->assertNull($post->fresh()->author_name);
        $this->actingAs($author)->get('/admin/blog/'.$post->id.'/edit')->assertForbidden();
    }

    public function test_owner_switch_cannot_create_as_someone_else_or_change_profile(): void
    {
        $owner=$this->member('owner');
        $author=$this->member('author','Switched Author');
        $this->actingAs($owner)->post(route('rapidcalc.admin.users.impersonate.start',$author),[
            'current_password'=>'Owner-Password123!',
        ])->assertRedirect();
        $this->assertAuthenticatedAs($author);
        $this->post('/admin/blog',$this->blog('switch-blog'))->assertForbidden();
        $this->post('/admin/guides',$this->guide('switch-guide'))->assertForbidden();
        $this->put('/admin/account/author-profile',['public_author_name'=>'Changed'])->assertForbidden();
        $this->assertDatabaseMissing('calculatorgrove_posts',['slug'=>'switch-blog']);
        $this->assertDatabaseMissing('guides',['slug'=>'switch-guide']);
    }
}
