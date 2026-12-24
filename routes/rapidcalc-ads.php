<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapidCalcAdController as Ads;
Route::middleware(\App\Http\Middleware\RapidCalcAdmin::class)->prefix('admin/ads')->group(function(){
 Route::get('/',[Ads::class,'index'])->name('rapidcalc.admin.ads.index');
 Route::post('/settings',[Ads::class,'settings'])->name('rapidcalc.admin.ads.settings');
 Route::get('/create',[Ads::class,'create'])->name('rapidcalc.admin.ads.create');
 Route::post('/',[Ads::class,'store'])->name('rapidcalc.admin.ads.store');
 Route::get('/{ad}/edit',[Ads::class,'edit'])->name('rapidcalc.admin.ads.edit');
 Route::put('/{ad}',[Ads::class,'update'])->name('rapidcalc.admin.ads.update');
 Route::delete('/{ad}',[Ads::class,'destroy'])->name('rapidcalc.admin.ads.destroy');
 // RapidCalc admin demo route V190
 Route::post('/demo-preview',[\App\Http\Controllers\RapidCalcDemoAdController190::class,'update'])->name('rapidcalc.admin.ads.demo');
});
