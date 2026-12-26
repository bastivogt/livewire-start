<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

//Route::view('/', 'welcome')->name('home');
Route::get('/', function () {
    return redirect()->route('todos.index');
})->name('home');

Route::livewire('/auth/login', 'pages::auth.login')->name('auth.login');
Route::livewire('/auth/register', 'pages::auth.register')->name('auth.register');

Route::middleware('auth')->group(function () {
    Route::livewire('/todos', 'pages::todos.index')->name('todos.index');
    Route::livewire('/todos/create', 'pages::todos.create')->name('todos.create');
    Route::livewire('/todos/update/{todo}', 'pages::todos.update')->name('todos.update');
    Route::livewire('/todos/show/{todo}', 'pages::todos.show')->name('todos.show');
}); 

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'de'])) {
        Session::put('locale', $locale);
    }

    return back();
})->name('language.switch');




   
