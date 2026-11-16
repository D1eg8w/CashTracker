<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::get("/auth/register", function(){
    return view("auth.register");
})->name("register");

Route::get("/auth/login", function(){
    return view("auth.login");
})->name("login");