<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PostController;
use Database\Factories\Order_ItemFactory;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::resource('order',OrderController::class);
Route::get('order/restore/{id}',[OrderController::class,'restoree'])->name('restor');
Route::delete('order/Hadrdelete/{id}',[OrderController::class,'forcedelete'])->name('HardDelete');


Route::resource('order_item',Order_ItemFactory::class);

Route::get('ord/{name}',function($name){
    return $name ;
})->where('name','prof.');

Route::get('ord/{number}',function($number){
    return $number ;
})->whereIn('number',['09999','121212','321321']);
Route::get('ord/{value}',function($value){
    return $value ;
})->whereIn('value',['ok','not found']);



Route::get('post',[PostController::class,'index']);
Route::get('comment',[CommentController::class,'index'])->middleware('auth');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
