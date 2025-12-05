@extends('layouts.app')

@section('content')
    <h1>{{$article->name}}</h1>
	<a href="{{ route('articles.edit', ['id' => $article->id]) }}">Редактировать</a>
    <div>{{$article->body}}</div>
@endsection
