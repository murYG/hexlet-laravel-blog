<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
	$urls = [
		[
			'title' => 'О блоге',
			'href' => route('page.about')
		],
		[
			'title' => 'Статьи',
			'href' => route('articles.index')
		]
		
	];
	
    return view('index', ['urls' => $urls]);
});

Route::get('about', [PageController::class, 'about'])->name('page.about');
Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');