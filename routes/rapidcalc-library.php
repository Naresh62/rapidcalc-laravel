<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapidCalcLibraryController;
Route::middleware(\App\Http\Middleware\RapidCalcAdmin::class)->prefix('admin/library')->group(function(){
 Route::post('/{kind}/bulk',[RapidCalcLibraryController::class,'bulk'])->where('kind','pages|guides')->name('rapidcalc.admin.library.bulk');
});
