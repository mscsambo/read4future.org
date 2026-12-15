@extends('page')

@section('title', 'What We Do')
@section('description', 'Read about the '.config('foundation.name_en').' village library, books for the primary school, and study materials for students from poor families.')
@section('intro', 'We’re working in one village and its primary school. All three programmes are ongoing.')

@section('page-content')
    <nav class="jump" aria-label="On this page">
        <div class="wrap">
            <a href="#library">Village library</a>
            <a href="#library-gallery">Village library photos</a>
            <a href="#school">School books</a>
            <a href="#supplies">Study materials</a>
        </div>
    </nav>

    <section class="section wrap media" id="library" aria-labelledby="library-title">
        <div class="prose">
            <h2 id="library-title">A village library</h2>
            <p>We’re setting up a reading room that children can walk to. It will start with picture books and short stories they can read there or borrow to take home.</p>
            <h3>What it will include</h3>
            <ul>
                <li>Books in Khmer and English, and bilingual books</li>
                <li>Shelves that younger children can reach</li>
                <li>Space to read alone or share a story with friends</li>
                <li>A simple way to borrow and return books</li>
            </ul>
            <p><a class="button" href="{{ route('library-activities') }}">See village library activities</a></p>
            <p><a class="text-link" href="{{ route('involved') }}#books">Share books for the library <span aria-hidden="true">→</span></a></p>
        </div>
        @include('partials.photo', [
            'name' => 'village-library',
            'alt' => 'A children’s library with full bookshelves, a round table, and small chairs',
            'fallback' => [
                'src' => 'foundation/village-library-concept.webp',
                'alt' => 'Illustration of a wooden village reading room with low bookshelves, stools, and open storybooks on a table',
                'caption' => 'Concept illustration of the village library.',
            ],
        ])
    </section>

    <section class="section wrap rule-top" id="library-gallery" aria-labelledby="library-gallery-title">
        <header class="section-head">
            <h2 id="library-gallery-title">Village Library</h2>
            <p>Children browse the bookshelves and sit at low tables to look through picture books.</p>
        </header>

        <div class="activity-gallery">
            @foreach ([
                '480801032_964537852526416_1302095071684886580_n.jpg' => 'A child reaches for a book while another looks at a picture book at a low table',
                '480815119_964537905859744_2345709247879214877_n.jpg' => 'Three children gather by wooden bookshelves beside low reading tables',
                '480833473_964537925859742_490505176682531006_n.jpg' => 'Two children browse the books on the bottom shelves',
                '481258182_964537869193081_6659305348119195777_n.jpg' => 'A seated child holds up an open book while two others look through the shelves',
            ] as $photo => $alt)
                <img src="{{ asset('img/library/'.$photo) }}" alt="{{ $alt }}" width="573" height="1280" loading="lazy" decoding="async">
            @endforeach
        </div>
    </section>

    <section class="section tint" id="school" aria-labelledby="school-title">
        <div class="wrap media">
            @include('partials.photo', [
                'name' => 'school-books',
                'alt' => 'Covers of several Khmer children’s storybooks',
                'fallback' => [
                    'src' => 'foundation/library-books.webp',
                    'alt' => 'Illustrative image of a stack of children’s books and an open picture book on a wooden table',
                    'caption' => 'Illustrative image.',
                ],
            ])
            <div class="prose">
                <h2 id="school-title">Books for our primary school</h2>
                <p>Our founder went to this school when its library had only a few books. We ask teachers what is missing before we buy or collect anything for it.</p>
                <h3>What teachers can ask for</h3>
                <ul>
                    <li>Textbooks for the grades that are short of them</li>
                    <li>Reading books to use in class</li>
                    <li>Materials for the school library</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section wrap photo-row" id="supplies" aria-labelledby="supplies-title">
        @include('partials.photo', [
            'name' => 'study-materials',
            'alt' => 'Study materials for students',
            'fallback' => [
                'src' => 'foundation/study-materials.svg',
                'alt' => 'Illustration of notebooks, an open exercise book, and a basket of coloured pencils on a table',
                'caption' => 'Illustration of the study materials students need.',
            ],
        ])
        <div class="prose">
            <h2 id="supplies-title">Study materials for students from poor families</h2>
            <p>Some families find it hard to pay for the things a child needs at school. We’re working to help their children with:</p>
            <ul>
                <li>Textbooks for their grade</li>
                <li>Notebooks, pencils, and pens</li>
                <li>Other basic classroom supplies</li>
            </ul>
            <p><a class="text-link" href="{{ route('involved') }}#supplies">Give study materials <span aria-hidden="true">→</span></a></p>
        </div>
    </section>

    @include('partials.donation')
@endsection
