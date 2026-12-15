@extends('layout')

@section('title', 'Village library and school support')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <div class="wrap hero-inner">
            <div>
                <h1 id="hero-title">A library for our village</h1>
                <p class="lead">We’re setting up a library where children in our village can read and borrow books. We’re also working to bring books to our local primary school and study materials to students from poor families.</p>
                <div class="actions">
                    <a class="button" href="{{ route('programs') }}">See our work</a>
                    <a class="button button-outline" href="{{ route('involved') }}">Ways to help</a>
                </div>
            </div>
            @include('partials.photo', [
                'name' => 'home-top',
                'alt' => 'Children’s reading and books',
                'loading' => 'eager',
                'fallback' => [
                    'src' => 'foundation/village-library-concept.webp',
                    'alt' => 'Illustration of a wooden village reading room with low bookshelves, stools, and open storybooks on a table',
                    'caption' => 'Concept illustration of the village library.',
                ],
            ])
        </div>
    </section>

    <section class="section wrap split" aria-labelledby="why-title">
        <h2 id="why-title">It started with a school library that had only a few books</h2>
        <div class="prose">
            <p>Our founder learned to read around Grade 1 in a rural village in Cambodia. The family could rarely afford books, and the primary school library had only a few to choose from.</p>
            <p>{{ config('foundation.name_en') }} wants children growing up in that village today to have more to read, at school and at home.</p>
            <p><a class="text-link" href="{{ route('about') }}#founders-story">Read the founder’s story <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

    <section class="section tint" aria-labelledby="programs-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="programs-title">What we’re doing</h2>
                <p>Our work has three parts, all for children in one village and its primary school.</p>
            </div>
            @include('partials.program-cards')
        </div>
    </section>

    <section class="section wrap media" aria-labelledby="status-title">
        @include('partials.photo', [
            'name' => 'home-middle',
            'alt' => 'Books for the village library',
            'fallback' => [
                'src' => 'foundation/library-books.webp',
                'alt' => 'Illustrative image of children’s picture books open on a wooden table beside a window',
                'caption' => 'Illustrative image. The library has not opened yet.',
            ],
        ])
        <div class="prose">
            <h2 id="status-title">Where things stand</h2>
            <p>Our work is under way. We’re setting up the village library and collecting children’s books in Khmer and English.</p>
            <p>If you have books to give, or want to help set up the room, this is a good time to get in touch.</p>
            <p><a class="text-link" href="{{ route('impact') }}">See our work now <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

    <section class="section wrap rule-top" aria-labelledby="help-title">
        <div class="section-head">
            <h2 id="help-title">You can help</h2>
        </div>
        <ul class="link-rows" role="list">
            <li><a href="{{ route('involved') }}#books"><strong>Share books</strong><span>Picture books and early readers in good condition</span></a></li>
            <li><a href="{{ route('involved') }}#supplies"><strong>Give study materials</strong><span>Notebooks, pencils, and textbooks for students from poor families</span></a></li>
            <li><a href="{{ route('involved') }}#time"><strong>Give your time</strong><span>Sort books, set up the room, or plan reading activities</span></a></li>
        </ul>
    </section>

    @include('partials.donation')
@endsection
