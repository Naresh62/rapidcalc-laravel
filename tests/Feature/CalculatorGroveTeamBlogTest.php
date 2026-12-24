<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\CalculatorGrovePost;
use App\Models\RapidCalcPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CalculatorGroveTeamBlogTest extends TestCase {
    use RefreshDatabase;
    private function user(string $role): User {
        $user=User::factory()->create();
        $user->forceFill(['is_rapidcalc_admin'=>true,'admin_role'=>$role])->save();
        return $user;
    }
    private function blogData(): array {
        return ['title'=>'Useful calculator article','slug'=>'useful-calculator-article',
            'excerpt'=>'Learn a practical method.','body'=>"## Method\n<script>alert(1)</script>\n[x](javascript:alert(1))\n**Example**",
            'seo_title'=>'Useful calculator article','seo_description'=>'Learn a practical method.','author_name'=>'Editor','published'=>0];
    }
    private function calcData(): array {
        return ['title'=>'Team ratio draft','slug'=>'team-ratio-draft','category'=>'math','engine'=>'ratio',
            'description'=>'Compare ratios.','seo_title'=>'Team ratio draft','seo_description'=>'Compare ratios.',
            'sections'=>[['heading'=>'Method','body'=>'Divide by the GCD.']],'published'=>0];
    }
    public function test_owner_can_create_restricted_team_account_but_not_another_owner(): void {
        $owner=$this->user('owner');
        $payload=['name'=>'Team editor','email'=>'team@example.test','role'=>'calculator_editor','password'=>'Temp-Password123!','password_confirmation'=>'Temp-Password123!'];
        $this->get('/admin/users')->assertRedirect('/admin/login');
        $this->actingAs($owner)->get('/admin/users')->assertOk();
        $this->post('/admin/users',[...$payload,'role'=>'owner'])->assertSessionHasErrors('role');
        $this->post('/admin/users',$payload)->assertRedirect('/admin/users');
        $user=User::where('email',$payload['email'])->firstOrFail();
        $this->assertTrue(Hash::check($payload['password'],$user->password));
        $this->assertDatabaseHas('users',['id'=>$user->id,'admin_role'=>'calculator_editor','admin_must_change_password'=>true]);
        $this->put('/admin/users/'.$owner->id,[...$payload,'active'=>0])->assertForbidden();
        $this->assertDatabaseHas('calculatorgrove_activity',['actor_id'=>$owner->id,'subject_id'=>$user->id,'action'=>'created']);
        $this->actingAs($user)->get('/admin')->assertRedirect('/admin/account');
        $this->get('/admin/account')->assertOk();
        $this->put('/admin/account/password',['current_password'=>$payload['password'],'password'=>'New-Password123!','password_confirmation'=>'New-Password123!'])->assertRedirect('/admin');
        $this->assertDatabaseHas('users',['id'=>$user->id,'admin_must_change_password'=>false]);
        $this->actingAs($user->fresh())->get('/admin/users')->assertForbidden();
        $this->actingAs($owner)->put('/admin/users/'.$user->id,['name'=>$user->name,'email'=>$user->email,'role'=>'calculator_editor','active'=>0])->assertRedirect('/admin/users');
        $this->actingAs($user->fresh())->get('/admin')->assertForbidden();
    }
    public function test_unrecognized_role_is_not_an_admin(): void {
        $user=$this->user('unexpected');
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }
    public function test_calculator_editor_cannot_change_or_publish_live_calculators(): void {
        $editor=$this->user('calculator_editor');
        $this->actingAs($editor)->get('/admin')->assertOk();
        foreach(['/admin/blog','/admin/guides','/admin/ads','/admin/users','/admin/activity','/admin/support'] as $route)$this->get($route)->assertForbidden();
        $data=$this->calcData();
        $this->post('/admin/pages',[...$data,'published'=>1])->assertForbidden();
        $this->post('/admin/pages',$data)->assertRedirect();
        $page=RapidCalcPage::where('slug',$data['slug'])->firstOrFail();
        $this->assertFalse((bool)$page->published);
        $this->post('/admin/library/pages/bulk',['action'=>'publish','ids'=>[$page->id]])->assertForbidden();
        $manager=$this->user('content_manager');
        $this->actingAs($manager)->put('/admin/pages/'.$page->id,[...$data,'published'=>1,'updated_at'=>$page->getRawOriginal('updated_at')])->assertRedirect();
        $page->refresh();$this->assertTrue((bool)$page->published);
        $this->actingAs($editor)->get('/admin/pages/'.$page->id.'/edit')->assertForbidden();
        $this->put('/admin/pages/'.$page->id,[...$data,'published'=>0,'updated_at'=>$page->getRawOriginal('updated_at')])->assertForbidden();
    }
    public function test_blog_editor_cannot_publish_and_public_blog_only_shows_published_content(): void {
        $editor=$this->user('blog_editor');
        $this->actingAs($editor)->get('/admin')->assertRedirect('/admin/blog');
        $this->get('/admin/blog')->assertOk();
        $this->get('/admin/pages/create')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $data=$this->blogData();
        $this->post('/admin/blog',[...$data,'published'=>1])->assertForbidden();
        $this->post('/admin/blog',$data)->assertRedirect();
        $post=CalculatorGrovePost::where('slug',$data['slug'])->firstOrFail();
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->get('/admin/blog/'.$post->id.'/preview')->assertOk()->assertHeader('X-Robots-Tag','noindex, nofollow')->assertDontSee('<script>alert(1)</script>',false);
        config(['rapidcalc_admin.indexable'=>true]);
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/blog/'.$post->slug.'/',false);
        $this->actingAs($this->user('content_manager'))->put('/admin/blog/'.$post->id,[...$data,'updated_at'=>$post->getRawOriginal('updated_at'),'published'=>1])->assertRedirect();
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('Useful calculator article')->assertDontSee('<script>alert(1)</script>',false)->assertDontSee('href="javascript:',false);
        $this->get('/blog')->assertOk()->assertSee($post->title);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/blog/'.$post->slug.'/',false);
        $this->actingAs($editor)->put('/admin/blog/'.$post->id,[...$data,'updated_at'=>$post->fresh()->getRawOriginal('updated_at')])->assertForbidden();
    }
}
