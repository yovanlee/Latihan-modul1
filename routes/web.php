<?php

use App\Http\Controllers\produkcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/halo', function () {
    return 'Hello World';
});

Route::view('/welcome','welcome');

Route::get('/submission/review/{id}', function ($id) {
    return "Nilai parameter yang dikirim adalah ".$id;
});

Route::get('/produk', [produkcontroller::class, 'index']);
Route::get('/produk/show', [produkcontroller::class, 'show']);
Route::get('/produk/show1', [produkcontroller::class, 'show1']);

Route::get('/halaman',function(){
$title = 'Harry Pooter';
$content = 'harry potter and the deathly hallows: part 2';
return view('content.halaman',compact('title','content'));
});