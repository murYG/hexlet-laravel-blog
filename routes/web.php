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

Route::get('articles/create', [ArticleController::class, 'create'])
  ->name('articles.create');
Route::post('articles', [ArticleController::class, 'store'])
  ->name('articles.store');

Route::get('articles/{id}/edit', [ArticleController::class, 'edit'])
  ->name('articles.edit');
Route::patch('articles/{id}', [ArticleController::class, 'update'])
  ->name('articles.update');
  
# id – параметр, который зависит от конкретной статьи
# Фигурные скобки нужны для описания параметров маршрута
Route::get('articles/{id}', [ArticleController::class, 'show'])
  ->name('articles.show');