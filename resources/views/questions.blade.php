@extends('page')

@section('title', 'Common Questions')
@section('description', 'Answers about the '.config('foundation.name_en').' village library, book donations, and study materials for students.')
@section('intro', 'Answers about the library, giving, and volunteering.')

@section('page-content')
    <section class="section wrap split" aria-labelledby="library-questions">
        <h2 id="library-questions">The library and books</h2>
        <div>
            @include('partials.questions')
            <details>
                <summary>Do you accept books in English?</summary>
                <p>Yes. Simple English books can help children practise a second language. Khmer and bilingual books are just as welcome.</p>
            </details>
        </div>
    </section>

    <section class="section wrap split rule-top" aria-labelledby="giving-questions">
        <h2 id="giving-questions">Giving and volunteering</h2>
        <div>
            <details>
                <summary>What do donations pay for?</summary>
                <p>Donations can help pay for library books, textbooks, and study materials for students from poor families.</p>
            </details>
            <details>
                <summary>Who are the study materials for?</summary>
                <p>They are for students at the local primary school whose families struggle to pay for textbooks, notebooks, and other basics. How many students we can help depends on donations.</p>
            </details>
            <details>
                <summary>How do I give money?</summary>
                @if (config('foundation.donation_url'))
                    <p>Use the <a href="{{ config('foundation.donation_url') }}">donation page</a>, or contact us if you have a question first.</p>
                @else
                    <p>Send us a <a href="{{ route('contact', ['topic' => 'donation']) }}#message">donation inquiry</a> and we’ll reply with the details.</p>
                @endif
            </details>
            <details>
                <summary>Can I volunteer?</summary>
                <p>Yes. You can help sort books, set up the reading space, or plan reading activities. <a href="{{ route('contact', ['topic' => 'volunteer']) }}#message">Tell us how you’d like to help</a>.</p>
            </details>
        </div>
    </section>

    <section class="section wrap split rule-top" aria-labelledby="foundation-questions">
        <h2 id="foundation-questions">The foundation</h2>
        <div>
            <details>
                <summary>Where do you work?</summary>
                <p>Our main office is in Phnom Penh. Our work starts in the rural village where our founder grew up, and at the primary school there.</p>
            </details>
            <details>
                <summary>What is your registration ID?</summary>
                <p>Our registration ID is {{ config('foundation.registration_id') }}.</p>
            </details>
        </div>
    </section>
@endsection
