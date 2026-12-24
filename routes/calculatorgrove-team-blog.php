<?php
use App\Http\Controllers\CalculatorGroveTeamController as Team;
use App\Http\Controllers\CalculatorGroveBlogController as Blog;
use App\Http\Middleware\RapidCalcAdmin;
use Illuminate\Support\Facades\Route;
Route::middleware(RapidCalcAdmin::class)->prefix('admin')->group(function(){
    Route::get('/account',[Team::class,'account'])->name('rapidcalc.admin.account');
    Route::put('/account/password',[Team::class,'password'])->middleware('throttle:5,1')->name('rapidcalc.admin.account.password');
    Route::put('/account/author-profile',[Team::class,'authorProfile'])->name('rapidcalc.admin.account.author');
    Route::get('/users',[Team::class,'index'])->name('rapidcalc.admin.users.index');
    Route::get('/users/{user}/login-as',[\App\Http\Controllers\CalculatorGroveImpersonationController::class,'confirm'])->whereNumber('user')->name('rapidcalc.admin.users.impersonate.confirm');
    Route::post('/users/{user}/login-as',[\App\Http\Controllers\CalculatorGroveImpersonationController::class,'start'])->whereNumber('user')->middleware('throttle:5,1')->name('rapidcalc.admin.users.impersonate.start');
    Route::post('/impersonation/stop',[\App\Http\Controllers\CalculatorGroveImpersonationController::class,'stop'])->name('rapidcalc.admin.impersonation.stop');
    Route::get('/users/create',[Team::class,'create'])->name('rapidcalc.admin.users.create');
    Route::post('/users',[Team::class,'store'])->name('rapidcalc.admin.users.store');
    Route::get('/users/{user}/edit',[Team::class,'edit'])->whereNumber('user')->name('rapidcalc.admin.users.edit');
    Route::put('/users/{user}',[Team::class,'update'])->whereNumber('user')->name('rapidcalc.admin.users.update');
    Route::get('/activity',[Team::class,'activity'])->name('rapidcalc.admin.activity');
    Route::get('/blog',[Blog::class,'adminIndex'])->name('rapidcalc.admin.blog.index');
    Route::get('/blog/create',[Blog::class,'create'])->name('rapidcalc.admin.blog.create');
    Route::post('/blog',[Blog::class,'store'])->name('rapidcalc.admin.blog.store');
    Route::get('/blog/{post}/edit',[Blog::class,'edit'])->whereNumber('post')->name('rapidcalc.admin.blog.edit');
    Route::put('/blog/{post}',[Blog::class,'update'])->whereNumber('post')->name('rapidcalc.admin.blog.update');
    Route::get('/blog/{post}/preview',[Blog::class,'preview'])->whereNumber('post')->name('rapidcalc.admin.blog.preview');
});
Route::get('/authors/{slug}',[\App\Http\Controllers\CalculatorGroveAuthorController::class,'show'])->where('slug','[a-z0-9]+(?:-[a-z0-9]+)*')->name('calculatorgrove.authors.show');
Route::get('/blog',[Blog::class,'index'])->name('calculatorgrove.blog.index');
Route::get('/blog/{slug}',[Blog::class,'show'])->where('slug','[a-z0-9]+(?:-[a-z0-9]+)*')->name('calculatorgrove.blog.show');
