<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapidCalcGuideController as Guides;
Route::middleware(\App\Http\Middleware\RapidCalcAdmin::class)->prefix('admin/guides')->group(function(){
 Route::get('/',[Guides::class,'adminIndex'])->name('rapidcalc.admin.guides.index');
 Route::get('/create',[Guides::class,'create'])->name('rapidcalc.admin.guides.create');
 Route::post('/',[Guides::class,'store'])->name('rapidcalc.admin.guides.store');
 Route::get('/{guide}/edit',[Guides::class,'edit'])->name('rapidcalc.admin.guides.edit');
 Route::put('/{guide}',[Guides::class,'update'])->name('rapidcalc.admin.guides.update');
 Route::get('/{guide}/preview',[Guides::class,'preview'])->name('rapidcalc.admin.guides.preview');
});
Route::get('/guides',[Guides::class,'index'])->name('rapidcalc.guides.index');
Route::get('/guides/{slug}',[Guides::class,'show'])->where('slug','[a-z0-9-]+')->name('rapidcalc.guides.show');
