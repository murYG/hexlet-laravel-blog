@extends('layouts.app')

<!-- Секция, содержимое которой обычный текст. -->
@section('title', 'Главная')

<!-- Секция, содержащая HTML блок. Имеет открывающую и закрывающую часть. -->
@section('content')
    <h1>Меню</h1>
    @foreach ($urls as $url)
        <div><a href="{{ $url['href'] }}">{{ $url['title'] }}</a></div>
    @endforeach
@endsection