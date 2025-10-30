<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function (){
    return view('about.about');
})->name('about');

Route::get('/support', function () {
    return view('support.support');
})->name('support');