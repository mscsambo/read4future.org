@extends('layout')

@section('content')
    <header class="page-heading">
        <div class="wrap">
            <h1>@yield('title')</h1>
            <p>@yield('intro')</p>
        </div>
    </header>

    @yield('page-content')
@endsection
