<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');


Route::prefix('pets')->group(function () {
    Route::get('/', 'PetController@index')->name('pets.index');
    Route::get('create', 'PetController@create')->name('pets.create');
    Route::post('', 'PetController@store')->name('pets.store');
    Route::get('/{pet}', 'PetController@show')->name('pets.show');
    Route::get('{pet}/edit', 'PetController@edit')->name('pets.edit');
    Route::put('{pet}', 'PetController@update')->name('pets.update');
    Route::delete('{pet}', 'PetController@destroy')->name('pets.destroy');
});
