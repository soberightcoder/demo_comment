<?php

use App\Http\Controllers\WebArticleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SPA 前端路由
|--------------------------------------------------------------------------
*/

// SPA 前端页面（所有页面都由前端渲染）
Route::get('/{any}', function () {
    return view('spa');
})->where('any', '.*');