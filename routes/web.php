<?php

use App\Models\Article;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('articles.index');
})->name('articles.index');

Route::get('/articles/create', function () {
    return view('articles.create');
})->name('articles.create');

Route::get('/articles/{article}/edit', function (Article $article) {
    return view('articles.edit', compact('article'));
})->name('articles.edit');