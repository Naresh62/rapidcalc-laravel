<?php
require __DIR__.'/rapidcalc-ads.php';
require __DIR__.'/rapidcalc-library.php';
require __DIR__.'/calculatorgrove-team-blog.php';
use App\Models\RapidCalcPage;
use App\Http\Controllers\RapidCalcAdminController;
use Illuminate\Support\Facades\Route;
Route::get('/',function () {
 $calculators=collect(\App\Support\RapidCalcSilos::groups())->flatMap(fn($group)=>$group['items'])->sortBy('title')->keyBy('slug');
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
 $posts=\App\Models\CalculatorGrovePost::where('published',true)->get();
 return response()->view('rapidcalc-sitemap',compact('pages','guides','posts'))->header('Content-Type','application/xml');
});


require __DIR__.'/rapidcalc-guides.php';

require __DIR__.'/rapidcalc-root-urls.php';
