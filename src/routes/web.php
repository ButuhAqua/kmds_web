<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/
Livewire::setUpdateRoute(function ($handle) {
    return Route::post(env('ASSET_PREFIX', '').'/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(env('ASSET_PREFIX', '').'/livewire/livewire.js', $handle);
});
/*
/ END
*/

// HOME
Route::get('/', [FrontendController::class, 'index'])->name('index');

// Sub Product
Route::get('/sub_product', [FrontendController::class, 'sub_product'])->name('sub_product');

// Monin
Route::get('/monin', [FrontendController::class, 'monin'])->name('monin');

Route::get('/syrup', [FrontendController::class, 'syrup'])->name('syrup');
Route::get('/sauce', [FrontendController::class, 'sauce'])->name('sauce');
Route::get('/frappe', [FrontendController::class, 'frappe'])->name('frappe');
Route::get('/fruitmix', [FrontendController::class, 'fruitmix'])->name('fruitmix');

// Lavazza
Route::get('/lavazza', [FrontendController::class, 'lavazza'])->name('lavazza');
Route::get('/lavazza2', [FrontendController::class, 'lavazza2'])->name('lavazza2');
Route::get('/lavazza3', [FrontendController::class, 'lavazza3'])->name('lavazza3');

// Milklab
Route::get('/milklab', [FrontendController::class, 'milklab'])->name('milklab');

// Dreamy
Route::get('/dreamy', [FrontendController::class, 'dreamy'])->name('dreamy');

// JTC
Route::get('/jtc_blender', [FrontendController::class, 'jtc_blenders'])->name('jtc_blender');
Route::get('/jtc_blender2', [FrontendController::class, 'jtc_blender2s'])->name('jtc_blender2');
Route::get('/jtc_blender3', [FrontendController::class, 'jtc_blender3s'])->name('jtc_blender3');

// IPilot
Route::get('/i_pilot', [FrontendController::class, 'i_pilots'])->name('i_pilot');
Route::get('/i_pilot2', [FrontendController::class, 'i_pilot2s'])->name('i_pilot2');
Route::get('/i_pilot3', [FrontendController::class, 'i_pilot3s'])->name('i_pilot3');
Route::get('/i_pilot4', [FrontendController::class, 'i_pilot4s'])->name('i_pilot4');
Route::get('/i_pilot5', [FrontendController::class, 'i_pilot5s'])->name('i_pilot5');
Route::get('/i_pilot6', [FrontendController::class, 'i_pilot6s'])->name('i_pilot6');
Route::get('/i_pilot7', [FrontendController::class, 'i_pilot7s'])->name('i_pilot7');

// TIPS & RECIPE
Route::get('/recipe_video', [FrontendController::class, 'recipe_video'])->name('recipe_video');
Route::get('/recipe_video02', [FrontendController::class, 'recipe_video02'])->name('recipe_video02');

Route::get('/tips', [FrontendController::class, 'tips'])->name('tips');
Route::get('/tipsinner', [FrontendController::class, 'tipsinner'])->name('tipsinner');
Route::get('/tipsinner_02', [FrontendController::class, 'tipsinner_02'])->name('tipsinner_02');
Route::get('/tipsinner_03', [FrontendController::class, 'tipsinner_03'])->name('tipsinner_03');

// Instafeed
Route::get('/InstaFeed', [FrontendController::class, 'InstaFeed'])->name('InstaFeed');
Route::get('/InstaFeed2', [FrontendController::class, 'InstaFeed2'])->name('InstaFeed2');

// Investor Relation
Route::get('/annual_report', [FrontendController::class, 'annual_report'])->name('annual_report');
Route::get('/companys_prospectus', [FrontendController::class, 'companys_prospectus'])->name('companys_prospectus');
Route::get('/financial_report', [FrontendController::class, 'financial_report'])->name('financial_report');
Route::get('/companys_disclosure', [FrontendController::class, 'companys_disclosure'])->name('companys_disclosure');
Route::get('/press_release', [FrontendController::class, 'press_release'])->name('press_release');
Route::get('/general_meeting', [FrontendController::class, 'general_meeting'])->name('general_meeting');
Route::get('/csr_information', [FrontendController::class, 'csr_information'])->name('csr_information');

Route::get('/news', [FrontendController::class, 'news'])->name('news');
Route::get('/profile', [FrontendController::class, 'profile'])->name('profile');
Route::get('/about', [FrontendController::class, 'about'])->name('about');

Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');

Route::get('/faq_monin', [FrontendController::class, 'faq_monin'])->name('faq_monin');
Route::get('/faq_lavazza', [FrontendController::class, 'faq_lavazza'])->name('faq_lavazza');
Route::get('/faq_milklab', [FrontendController::class, 'faq_milklab'])->name('faq_milklab');
Route::get('/faq_bobaking', [FrontendController::class, 'faq_bobaking'])->name('faq_bobaking');
Route::get('/faq_santino', [FrontendController::class, 'faq_santino'])->name('faq_santino');
Route::get('/faq_jtc', [FrontendController::class, 'faq_jtc'])->name('faq_jtc');
Route::get('/faq_strawme', [FrontendController::class, 'faq_strawme'])->name('faq_strawme');
Route::get('/faq_ipilot', [FrontendController::class, 'faq_ipilot'])->name('faq_ipilot');
