<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapidCalcAdController as Ads;
Route::middleware(\App\Http\Middleware\RapidCalcAdmin::class)->prefix('admin/ads')->group(function(){
 Route::get('/',[Ads::class,'index'])->name('rapidcalc.admin.ads.index');
 Route::post('/settings',[Ads::class,'settings'])->name('rapidcalc.admin.ads.settings');
 Route::get('/create',[Ads::class,'create'])->name('rapidcalc.admin.ads.create');
 Route::post('/',[Ads::class,'store'])->name('rapidcalc.admin.ads.store');
 Route::prefix('partnerships')->name('rapidcalc.admin.ads.partnerships.')->group(function(){
  Route::get('/',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'index'])->name('index');
  Route::post('/settings',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'settings'])->name('settings');
  Route::get('/brands/create',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'newBrand'])->name('brands.create');
  Route::post('/brands',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'storeBrand'])->name('brands.store');
  Route::get('/brands/{brand}/edit',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'editBrand'])->name('brands.edit');
  Route::put('/brands/{brand}',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'updateBrand'])->name('brands.update');
  Route::get('/campaigns/create',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'newCampaign'])->name('campaigns.create');
  Route::post('/campaigns',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'storeCampaign'])->name('campaigns.store');
  Route::get('/campaigns/{campaign}/edit',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'editCampaign'])->name('campaigns.edit');
  Route::put('/campaigns/{campaign}',[\App\Http\Controllers\CalculatorGrovePartnershipController::class,'updateCampaign'])->name('campaigns.update');
 });
 Route::get('/{ad}/edit',[Ads::class,'edit'])->name('rapidcalc.admin.ads.edit');
 Route::put('/{ad}',[Ads::class,'update'])->name('rapidcalc.admin.ads.update');
 Route::delete('/{ad}',[Ads::class,'destroy'])->name('rapidcalc.admin.ads.destroy');
 // RapidCalc admin demo route V190
 Route::post('/demo-preview',[\App\Http\Controllers\RapidCalcDemoAdController190::class,'update'])->name('rapidcalc.admin.ads.demo');
});
