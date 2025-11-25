<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admnincontroller;
use App\Http\Controllers\commentcontroller;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Auth\Events\Logout;

Route::get('/', function () {
    return view('welcome');
});



// Route::middleware(['loginakun'])->group(function(){



Route::get('/', [admnincontroller::class,'home'])->name('home')->middleware('auth');

Route::get('/about', [admnincontroller::class,'about'])->name('about');
Route::get('/tambah', [admnincontroller::class,'tambahData'])->name('tambahdata');
Route::post('/kirimdata', [admnincontroller::class,'kirim'])->name('post_kirim');
Route::get('/editdata{id}',[admnincontroller::class,'edit'])->name('edit');
Route::post('/updatedata/{id}', [admnincontroller::class,'ganti'])->name('update_data');
Route::get('/delete/{id}', [admnincontroller::class,'hapus'])->name('hapus_data');
Route::get('/sampahdata', [admnincontroller::class,'sampah'])->name('sampah_data');
Route::get('/restore/{id}', [admnincontroller::class,'kembalikan'])->name('restore_data');
Route::get('/hapuspermanen{id}', [admnincontroller::class,'permanen'])->name('hapus_permanent');
Route::get('/artikelsearch', [admnincontroller::class,'cariData'])->name('search_data');



Route::get('/master', [admnincontroller::class,'master']);


//comment

Route::get('/komen', [commentcontroller::class,'index']) -> name('coment');
Route::get('/tambahkomen', [commentcontroller::class,'tambahkomen'])->name('tambah_coment');
Route::post('/kirimkomen', [commentcontroller::class,'kirimkomen'])->name('post_komen');
Route::get('/editkomen{id}',[commentcontroller::class,'editkomen'])->name('edit_komen');
Route::put('/updatekomen{id}',[commentcontroller::class,'updatekomen'])->name('update_komen');
Route::get('/deletekomen{id}', [commentcontroller::class,'hapuskomen'])->name('hapus_coment');




// });

//LOGIN
Route::get('/register',[LoginController::class, 'registerakun'])->name('register_akun');
Route::post('/daftar', [LoginController::class,'daftarakun'])->name('daftar.akun');
Route::get('/login',[LoginController::class, 'loginakun'])->name('login_akun');
Route::post('/loginakun', [LoginController::class, 'login'])->name('login.submit');

Route::get('/logout', [LoginController::class,'logout'])->name('logout');


//user
Route::get('/users', [UserController::class, 'index'])->name('user_index');
Route::get('/detailpost/{id}', [UserController::class, 'detail'])->name('detailindex');