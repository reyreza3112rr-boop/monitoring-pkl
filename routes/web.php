<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', 'AuthManualController@loginForm')->name('login');
Route::post('/login', 'AuthManualController@login')->name('login.post');
Route::get('/register', 'AuthManualController@registerForm')->name('register');
Route::post('/register', 'AuthManualController@register')->name('register.post');
Route::post('/logout', 'AuthManualController@logout')->name('logout');
Route::group(['middleware' => ['auth']], function () {
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    Route::resource('log', 'LogKeluarMasukController');
});

Route::group(['middleware' => ['auth', 'role:admin']], function () {
    Route::resource('departemen', 'DepartemenController');
    Route::resource('karyawan', 'KaryawanController');

});