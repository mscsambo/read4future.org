@extends('page')

@section('title', 'Contact')
@section('description', 'Find out how to contact '.config('foundation.name_en').' about sharing books, contributing study materials, or volunteering.')
@section('intro', 'Write to or call '.config('foundation.name_en').' about the village library, books, study materials for students, or volunteering.')

@section('page-content')
    @include('partials.contact-form')

    <section class="section tint" aria-labelledby="prepare-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="prepare-title">What would you like to talk about?</h2>
                <p>Choose a topic and we’ll fill in the subject for you. The notes show what to include.</p>
            </div>
            <div class="card-grid card-grid-2">
                <article class="card">
                    <h3><a href="{{ route('contact', ['topic' => 'books']) }}#message">Giving books</a></h3>
                    <p>The language, the ages they suit, and roughly how many you have.</p>
                </article>
                <article class="card">
                    <h3><a href="{{ route('contact', ['topic' => 'supplies']) }}#message">Giving study materials</a></h3>
                    <p>What you’d like to give, such as notebooks, pencils, or textbooks. We can check it against what is needed.</p>
                </article>
                <article class="card">
                    <h3><a href="{{ route('contact', ['topic' => 'volunteer']) }}#message">Volunteering</a></h3>
                    <p>Where you are, when you’re free, and how you’d like to help.</p>
                </article>
                <article class="card">
                    <h3><a href="{{ route('contact', ['topic' => 'donation']) }}#message">Making a donation</a></h3>
                    <p>Any question about giving money, and the best way to reach you.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section wrap split" aria-labelledby="questions-title">
        <h2 id="questions-title">Common questions</h2>
        <div>
            @include('partials.questions')
            <p class="after-list"><a class="text-link" href="{{ route('questions') }}">See all questions <span aria-hidden="true">→</span></a></p>
        </div>
    </section>
@endsection
