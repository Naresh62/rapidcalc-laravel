<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapidCalcSupportController as Support;
Route::get('/contact-us/',[Support::class,'contact'])->name('rapidcalc.support.contact');
Route::get('/report-a-bug/',[Support::class,'bug'])->name('rapidcalc.support.bug');
Route::post('/contact-us/',[Support::class,'store'])->defaults('kind','contact')->middleware('throttle:5,10')->name('rapidcalc.support.contact.store');
Route::post('/report-a-bug/',[Support::class,'store'])->defaults('kind','bug')->middleware('throttle:5,10')->name('rapidcalc.support.bug.store');
Route::middleware(\App\Http\Middleware\RapidCalcAdmin::class)->prefix('admin/support')->group(function(){
 Route::get('/',[Support::class,'index'])->name('rapidcalc.support.index');
 Route::get('/{support}',[Support::class,'show'])->whereNumber('support')->name('rapidcalc.support.show');
 Route::patch('/{support}',[Support::class,'update'])->whereNumber('support')->name('rapidcalc.support.update');
});
