<?php
use App\Models\RapidCalcPage;
use App\Http\Controllers\RapidCalcAdminController;
use Illuminate\Support\Facades\Route;
Route::get('/',function () {
 $calculators=RapidCalcPage::where('published',true)->orderBy('title')->get()->keyBy('slug');
 $homeGuides=\App\Models\RapidCalcGuide::where('published',true)->latest('published_at')->limit(3)->get();
 return view('rapidcalc-home',compact('calculators','homeGuides'));
})->name('rapidcalc.home');
Route::get('/admin/login',[RapidCalcAdminController::class,'loginForm'])->name('rapidcalc.admin.login');
Route::post('/admin/login',[RapidCalcAdminController::class,'login'])->middleware('throttle:5,1');
Route::middleware(\App\Http\Middleware\RapidCalcAdmin::class)->prefix('admin')->group(function () {
 Route::get('/',[RapidCalcAdminController::class,'index'])->name('rapidcalc.admin.index');
 Route::post('/logout',[RapidCalcAdminController::class,'logout'])->name('rapidcalc.admin.logout');
 Route::get('/pages/create',[RapidCalcAdminController::class,'create'])->name('rapidcalc.admin.create');
 Route::post('/pages',[RapidCalcAdminController::class,'store'])->name('rapidcalc.admin.store');
 Route::get('/pages/{page}/edit',[RapidCalcAdminController::class,'edit'])->name('rapidcalc.admin.edit');
 Route::put('/pages/{page}',[RapidCalcAdminController::class,'update'])->name('rapidcalc.admin.update');
 Route::get('/pages/{page}/preview',[RapidCalcAdminController::class,'preview'])->name('rapidcalc.admin.preview');
});
Route::get('/sitemap.xml',function () {
 abort_unless(config('rapidcalc_admin.indexable'),404);
 $pages=RapidCalcPage::where('published',true)->get();
 $guides=\App\Models\RapidCalcGuide::where('published',true)->get();
 return response()->view('rapidcalc-sitemap',compact('pages','guides'))->header('Content-Type','application/xml');
});


require __DIR__.'/rapidcalc-guides.php';

Route::get('/{category}/{slug}',function(string $category,string $slug) {
 $path='/'.$category.'/'.$slug.'/';
 $query=RapidCalcPage::where('published',true);
 if($slug==='ratio-calculator' && in_array($category,['math','utility'],true)) {
  $page=$query->where('slug','ratio-calculator')->firstOrFail();
 } else {
  $page=$query->where(function($q)use($path,$category,$slug){
   $q->where('public_path',$path)->orWhere(function($fallback)use($category,$slug){
    $fallback->whereNull('public_path')->where('category',$category)->where('slug',$slug);
   });
  })->firstOrFail();
 }
 $data=\App\Support\RapidCalcRegistry::viewData($page);
 $canonicalPath=parse_url($data['calculator']['public_url'],PHP_URL_PATH);
 if(rtrim($path,'/')!==rtrim($canonicalPath,'/')) {
  $suffix=request()->getQueryString();
  return redirect($data['calculator']['public_url'].($suffix?'?'.$suffix:''),301);
 }
 return view('calculators.show',$data);
})->where(['category'=>'[a-z-]+','slug'=>'[a-z0-9-]+'])->name('rapidcalc.calculator');
