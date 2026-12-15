@extends('page')

@section('title', 'Page not found')
@section('intro', 'This page doesn’t exist or has moved.')

@section('page-content')
    <section class="section wrap">
        <a class="button" href="{{ route('home') }}">Go to the home page</a>
    </section>
@endsection
