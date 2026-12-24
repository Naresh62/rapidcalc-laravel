<?php
require __DIR__.'/rapidcalc-support.php';
require __DIR__.'/calculatorgrove-info.php';
require __DIR__.'/rapidcalc-silos.php';
use App\Models\RapidCalcPage;
use App\Support\RapidCalcUrl;
use App\Support\RapidCalcRegistry;
use Illuminate\Support\Facades\Route;

// Only real published calculators resolve. Static routes are registered first.
Route::get('/{slug}',function(string $slug) {
 abort_if(in_array($slug,RapidCalcUrl::reserved(),true),404);
 $page=RapidCalcPage::where('published',true)->where('slug',$slug)->firstOrFail();
 return view('calculators.show',RapidCalcRegistry::viewData($page));
})->where('slug','[a-z0-9]+(?:-[a-z0-9]+)*')->name('rapidcalc.calculator');

// Keep saved historical paths as aliases without changing database content.
Route::get('/{category}/{slug}',function(string $category,string $slug) {
 abort_if(in_array($slug,RapidCalcUrl::reserved(),true),404);
 $page=RapidCalcPage::where('published',true)->where('slug',$slug)->firstOrFail();
 $path='/'.$category.'/'.$slug.'/';
 $saved=$page->public_path;
 $valid=$saved ? rtrim($saved,'/')===rtrim($path,'/') : $category===$page->category;
 if($slug==='ratio-calculator') $valid=$valid || in_array($category,['math','utility'],true);
 abort_unless($valid,404);
 $query=request()->getQueryString();
 return redirect(RapidCalcUrl::page($page).($query?'?'.$query:''),301);
})->where(['category'=>'[a-z-]+','slug'=>'[a-z0-9]+(?:-[a-z0-9]+)*'])->name('rapidcalc.calculator.legacy');
