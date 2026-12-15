@extends('page')

@section('title', 'Our Mission')
@section('description', config('foundation.name_en').' is setting up a village library, supporting the primary school its founder attended, and helping to give study materials to students from poor families.')
@section('intro', config('foundation.name_en').' works to give children in our village a place to read, books they can take home, and the study materials they need for school, even when their families cannot afford them.')

@section('page-content')
    <section class="section wrap media" aria-labelledby="mission-title">
        <div class="prose">
            <h2 id="mission-title">Why reading comes first</h2>
            <p>When our founder was learning to read, there were few books in the school library and buying books was hard for the family. We’re working so that children in the same village have books they can pick up after class or take home to read.</p>
            <p>Our name, <span lang="km">{{ config('foundation.name') }}</span>, says why. A child who reads well can keep learning, in school and long after it.</p>
            <p><a class="text-link" href="{{ route('about') }}#founders-story">Read the founder’s story <span aria-hidden="true">→</span></a></p>
        </div>
        @include('partials.photo', [
            'name' => 'our-mission',
            'alt' => '',
            'loading' => 'eager',
            'fallback' => [
                'src' => 'foundation/village-library-concept.webp',
                'alt' => 'Illustration of a wooden village reading room with low bookshelves, stools, and open storybooks on a table',
                'caption' => 'Concept illustration of the village library.',
            ],
        ])
    </section>

    <section class="section tint" aria-labelledby="hopes-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="hopes-title">What we want for every child in the village</h2>
            </div>
            <div class="card-grid">
                <article class="card">
                    <h3>Somewhere to go after school</h3>
                    <p>A room where children can read on their own or share a story with friends.</p>
                </article>
                <article class="card">
                    <h3>Books worth borrowing</h3>
                    <p>Picture books, folk tales, and short stories in Khmer and English, chosen for different ages.</p>
                </article>
                <article class="card">
                    <h3>What they need to study</h3>
                    <p>Textbooks, notebooks, and pencils for students whose families struggle to pay for them.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section wrap split" aria-labelledby="mission-plans-title">
        <div class="prose">
            <h2 id="mission-plans-title">How we’re doing it</h2>
            <p>This work is ongoing. Some parts happen at the same time, and how far we can go depends on what people give.</p>
            <p><a class="text-link" href="{{ route('impact') }}">See our work now <span aria-hidden="true">→</span></a></p>
        </div>
        <ol class="steps">
            <li>
                <h3>Listening to teachers and children</h3>
                <p>We ask teachers which grades need more books, and children what they like to read.</p>
            </li>
            <li>
                <h3>Collecting books</h3>
                <p>We’re gathering new and gently used children’s books, to sort by language and age.</p>
            </li>
            <li>
                <h3>Setting up the village library</h3>
                <p>We’re preparing a simple reading room where children can read together or borrow a book.</p>
            </li>
            <li>
                <h3>Supporting the school and its students</h3>
                <p>We’re working to supply the books teachers ask for, and study materials for students from poor families.</p>
            </li>
        </ol>
    </section>

    <section class="section wrap rule-top split" id="book-donations" aria-labelledby="mission-help-title">
        <h2 id="mission-help-title">Donate books to the village library</h2>
        <div class="prose">
            <p>We welcome <strong>new and gently used children’s books in Khmer and English</strong>. Bilingual books are welcome too.</p>
            <div class="actions">
                <a class="button" href="{{ route('contact', ['topic' => 'books']) }}#message">Contact us about books</a>
                <a class="text-link" href="{{ route('involved') }}#books">What we can use <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
@endsection
