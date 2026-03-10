<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureTokenIsValid;
use App\Http\Middleware\EnsureTokenIsValid2;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware(EnsureTokenIsValid::class);
/* })->middleware('tokenValid'); */
/* })->middleware([EnsureTokenIsValid::class,EnsureTokenIsValid2::class]); */


Route::get('/home',function(){
    return "home page";
});


Route::get('/test1',function(){ return "test1";})->middleware('tokenValid');
Route::get('/test2',function(){ return "test2";})->middleware('tokenValid');
Route::get('/test3',function(){ return "test3";})->middleware('tokenValid');


Route::middleware(['tokenValid'])->group(function () {
    Route::get('/test1',function(){ return "test1";});
    Route::get('/test2',function(){ return "test2";});
    Route::get('/test3',function(){ return "test3";});
});


Route::get('/dashboard',function(){ return "dashboard";})->middleware('role:admin');
Route::get('/moderation',function(){ return "moderation";})->middleware('role:moderateur');

Route::get('/admin',function(){ return "admin dashboard";});

Route::put('/post/{id}', function (string $id) {
 // ...
})->middleware('role:editor,publisher');
