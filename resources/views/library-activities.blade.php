@extends('page')

@section('title', 'Village Library Activities')
@section('description', 'See children choosing books and reading together at បណ្ណាល័យភូមិបុស្សក្រឡាញ់.')
@section('intro', 'Photos and stories from village library activities.')

@section('page-content')
    <article class="section wrap" id="boss-kranh" aria-labelledby="boss-kranh-title">
        <header class="section-head">
            <h2 id="boss-kranh-title" lang="km">បណ្ណាល័យភូមិបុស្សក្រឡាញ់</h2>
            <p>Children spent time choosing books from the shelves, reading on their own, and sharing stories with friends at the village library.</p>
        </header>

        <div class="activity-gallery">
            @foreach ([
                'reading-together.jpg' => 'Children reading together on the floor beside the library bookshelves',
                'choosing-books.jpg' => 'A child holding books beside the library shelves',
                'picture-book.jpg' => 'A child looking through a picture book at a table',
                'khmer-storybook.jpg' => 'A child reading a Khmer storybook by the library entrance',
            ] as $photo => $alt)
                <img src="{{ asset('img/boss-kranh/'.$photo) }}" alt="{{ $alt }}" width="960" height="1280" loading="lazy" decoding="async">
            @endforeach
        </div>

        <div class="prose">
            <p><a class="text-link" href="{{ 'https://www.facebook.com/hashtag/'.rawurlencode('បណ្ណាល័យភូមិបុស្សក្រឡាញ់') }}">See library posts on Facebook <span aria-hidden="true">↗</span></a></p>
            <p><a class="button" href="{{ route('involved') }}#books">Share books for the library</a></p>
        </div>
    </article>
@endsection
