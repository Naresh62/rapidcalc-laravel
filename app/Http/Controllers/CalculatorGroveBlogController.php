<?php
namespace App\Http\Controllers;
use App\Models\CalculatorGrovePost as Post;
use App\Models\RapidCalcPage;
use App\Support\CalculatorGroveAccess as Access;
use App\Support\CalculatorGroveActivity as Activity;
use App\Support\CalculatorGroveAuthors as Authors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class CalculatorGroveBlogController extends Controller {
    public function index(){
        $posts=Post::where('published',true)->orderByDesc('published_at')->orderByDesc('id')->paginate(12);
        $canonical=rtrim(url('/blog'),'/').'/';
        if($posts->currentPage()>1)$canonical.='?page='.$posts->currentPage();
        return view('blog.index',['posts'=>$posts,'canonicalUrl'=>$canonical,'forceNoindex'=>$posts->isEmpty()]);
    }
    public function show(string $slug){return view('blog.show',$this->publicData(Post::where('slug',$slug)->where('published',true)->firstOrFail()));}
    private function publicData(Post $post):array{return ['post'=>$post,'relatedCalculator'=>$post->calculator()->where('published',true)->first(),'canonicalUrl'=>$post->publicUrl()];}
    public function adminIndex(Request $request){
        $f=$request->validate(['q'=>'nullable|string|max:120','status'=>['nullable',Rule::in(['all','published','draft'])]]);
        $q=Authors::ownsOnly(Post::query(),$request->user());if(!empty($f['q']))$q->where(fn($x)=>$x->where('title','like','%'.$f['q'].'%')->orWhere('slug','like','%'.$f['q'].'%'));
        if(in_array($f['status']??'', ['published','draft'],true))$q->where('published',$f['status']==='published');
        return view('rapidcalc-admin.blog.index',['posts'=>$q->orderByDesc('updated_at')->orderByDesc('id')->paginate(25)->withQueryString(),'filters'=>$f]);
    }
    public function create(){abort_if(\App\Support\CalculatorGroveImpersonation::active(request()),403,'Return to your own account before creating articles.');return view('rapidcalc-admin.blog.edit',['post'=>null,'calculators'=>RapidCalcPage::orderBy('title')->get(['id','title'])]);}
    public function edit(Post $post){Authors::assertAccess(auth()->user(),$post);abort_if($post->published&&!Access::allows(auth()->user(),'blog.publish'),403);return view('rapidcalc-admin.blog.edit',['post'=>$post,'calculators'=>RapidCalcPage::orderBy('title')->get(['id','title'])]);}
    public function preview(Post $post){Authors::assertAccess(auth()->user(),$post);return response()->view('blog.show',$this->publicData($post))->header('X-Robots-Tag','noindex, nofollow')->header('Cache-Control','no-store');}
    private function data(Request $request,bool $creating): array {
        $rules=['title'=>'required|string|max:200','excerpt'=>'required|string|max:1000','body'=>'required|string|max:100000','seo_title'=>'required|string|max:200','seo_description'=>'required|string|max:500','related_calculator_id'=>['nullable','integer',Rule::exists('pages','id')],'published'=>'sometimes|boolean'];
        if($creating)$rules['slug']=['required','string','max:160','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','unique:calculatorgrove_posts,slug'];else $rules['updated_at']='required|string';
        $d=$request->validate($rules);$d['published']=$request->boolean('published');
        abort_if($d['published']&&!Access::allows($request->user(),'blog.publish'),403);
        return $d;
    }
    public function store(Request $request){
        $d=$this->data($request,true);$assignment=Authors::assignment($request);$d=[...$d,...$assignment,...Authors::review($request,$assignment)];
        $post=DB::transaction(function()use($d){$post=new Post;$post->forceFill([...$d,'published_at'=>$d['published']?now():null])->save();Activity::record($d['published']?'created_published':'created_draft','blog',$post->id);if($d['reviewed_at'])Activity::record('reviewed','blog',$post->id);return $post;});
        return redirect()->route('rapidcalc.admin.blog.edit',$post)->with('status','Article created.');
    }
    public function update(Request $request,Post $post){
        Authors::assertAccess($request->user(),$post);
        $publisher=Access::allows($request->user(),'blog.publish');
        abort_if($post->published&&!$publisher,403);
        $d=$this->data($request,false);$assignment=Authors::assignment($request,$post);$d=[...$d,...$assignment,...Authors::review($request,$assignment)];$expected=$d['updated_at'];unset($d['updated_at']);
        $d['published_at']=$post->published_at??($d['published']?now():null);
        $d['updated_at']=now()->max($post->updated_at->copy()->addSecond());
        $ok=DB::transaction(function()use($d,$expected,$post,$publisher){
            $q=Authors::ownsOnly(Post::whereKey($post->id)->where('updated_at',$expected),auth()->user());if(!$publisher)$q->where('published',false);
            if(!$q->update($d))return false;
            Activity::record($d['published']?'saved_published':'saved_draft','blog',$post->id);if($d['reviewed_at'])Activity::record('reviewed','blog',$post->id);return true;
        });
        if(!$ok)return back()->withErrors(['conflict'=>'The article changed elsewhere. Reload before saving.'])->withInput();
        return redirect()->route('rapidcalc.admin.blog.edit',$post)->with('status','Article saved.');
    }
}
