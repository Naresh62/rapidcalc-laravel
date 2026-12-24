<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapidCalcCategoryController;
Route::get('/{category}',[RapidCalcCategoryController::class,'show'])->where('category','finance|math|health|everyday|construction|converters|science|sports')->name('rapidcalc.category');

Route::get('/{category}/{topic}',[RapidCalcCategoryController::class,'topic'])->where('category','finance|math|health|everyday|construction|converters|science|sports')->where('topic','loans|savings-investments|business|shopping-tax|money-planning|geometry|numbers|statistics|grades|dates-time|travel')->name('rapidcalc.subcategory');
