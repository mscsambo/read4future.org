@extends('page')

@section('title', 'What We Do')
@section('description', 'Read about the '.config('foundation.name_en').' village library, books for the primary school, and study materials for students from poor families.')
@section('intro', 'We’re working in one village and its primary school. All three programmes are ongoing.')

@section('page-content')
    <nav class="jump" aria-label="On this page">
        <div class="wrap">
            <a href="#library">Village library</a>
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
