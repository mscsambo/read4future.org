@extends('page')

@section('title', 'Get Involved')
@section('description', 'Share children’s books, contribute study materials, volunteer, or donate to '.config('foundation.name_en').'.')
@section('intro', 'Help us open the village library, share books, and give study materials to students from poor families.')

@section('page-content')
    <section class="section wrap photo-row" id="books" aria-labelledby="books-title">
        <div class="photo">
            <img src="{{ asset('img/book-sharing/480820625_964611202519081_1561534087804847648_n.jpg') }}"
                 alt="Stacks of books with Khmer and English titles on a table" loading="lazy" decoding="async">
        </div>
        <div class="prose">
            <h2 id="books-title">Share books</h2>
            <p>We welcome new and gently used children’s books in Khmer and English. They will become part of the village library, where children can read them or borrow them.</p>
            <div class="card-grid card-grid-2">
                <div>
                    <h3>Most useful</h3>
                    <ul>
                        <li>Picture books and early readers</li>
                        <li>Folk tales and short stories</li>
                        <li>Simple English books</li>
                        <li>Bilingual books</li>
                    </ul>
                </div>
                <div>
                    <h3>Please ask us first</h3>
                    <ul>
                        <li>Textbooks, because the school needs certain grades and editions</li>
                        <li>Large collections that need transport</li>
                    </ul>
                </div>
            </div>
            <div class="actions">
                <a class="button" href="{{ route('contact', ['topic' => 'books']) }}#message">Tell us about your books</a>
                <a class="button button-outline" href="{{ route('library-activities') }}">See village library activities <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="section wrap photo-row rule-top" id="supplies" aria-labelledby="supplies-title">
        @include('partials.photo', ['name' => 'give-study-materials', 'alt' => 'A notebook surrounded by coloured pencils, markers, and other school supplies'])
        <div class="prose">
            <h2 id="supplies-title">Give study materials</h2>
            <p>Notebooks, pencils, pens, and textbooks can help students whose families struggle to pay for them. Contact us before you buy, so we can tell you what is needed.</p>
            <p><a class="button" href="{{ route('contact', ['topic' => 'supplies']) }}#message">Ask what is needed</a></p>
        </div>
    </section>

    <section class="section wrap photo-row rule-top" id="time" aria-labelledby="time-title">
        @include('partials.photo', ['name' => 'give-your-time', 'alt' => 'A children’s library with full bookshelves, tables, and small chairs'])
        <div class="prose">
            <h2 id="time-title">Give your time</h2>
            <p>Help sort books, set up the village library, or plan reading activities. Tell us where you are, when you’re free, and what you enjoy doing.</p>
            <p><a class="button" href="{{ route('contact', ['topic' => 'volunteer']) }}#message">Offer to volunteer</a></p>
        </div>
    </section>

    <section class="section tint" aria-labelledby="dropoff-title">
        <div class="wrap split">
            <h2 id="dropoff-title">How giving books or study materials works</h2>
            <ol class="steps">
                <li><h3>Send us a short list</h3><p>Tell us what you have, roughly how many, and what ages the books are for.</p></li>
                <li><h3>We reply</h3><p>We’ll let you know what the library or school can use.</p></li>
                <li><h3>Arrange a drop-off</h3><p>We’ll agree a time and place with you. Please wait for our reply before bringing anything to the office.</p></li>
            </ol>
        </div>
    </section>

    @include('partials.donation')
@endsection
