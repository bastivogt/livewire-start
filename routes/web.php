<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');


Route::livewire('/todos', 'pages::todos.index')->name('todos.index');
Route::livewire('/todos/create', 'pages::todos.create')->name('todos.create');
Route::livewire('/todos/update/{todo}', 'pages::todos.update')->name('todos.update');
   
