<?php
use Illuminate\Support\Facades\Route;

Route::view('/about-us', 'info.about', ['seoTitle' => 'About CalculatorGrove', 'seoDescription' => 'Learn what CalculatorGrove does and how to use its calculators.'])->name('cg.info.about');
Route::view('/privacy-policy', 'info.privacy', ['seoTitle' => 'Privacy Policy | CalculatorGrove', 'seoDescription' => 'How CalculatorGrove handles preferences, support requests, cookies and advertising.'])->name('cg.info.privacy');
Route::view('/disclaimer', 'info.disclaimer', ['seoTitle' => 'Disclaimer | CalculatorGrove', 'seoDescription' => 'Understand the limitations of calculator results and educational content.'])->name('cg.info.disclaimer');
Route::view('/editorial-policy', 'info.editorial', ['seoTitle' => 'Editorial Policy | CalculatorGrove', 'seoDescription' => 'Our approach to formulas, examples, article attribution and corrections.'])->name('cg.info.editorial');
Route::view('/terms-of-use', 'info.terms', ['seoTitle' => 'Terms of Use | CalculatorGrove', 'seoDescription' => 'Guidelines and conditions for using the public calculators, learning resources and feedback forms.'])->name('cg.info.terms');
