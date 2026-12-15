@extends('page')

@section('title', 'About Us')
@section('description', 'Read the story behind '.config('foundation.name_en').' and its work to support children in the village where its founder grew up.')
@section('intro')
    {{ config('foundation.name_en') }} is based in Phnom Penh, Cambodia. We work in the village where our founder grew up, and with its primary school.
@endsection

@section('page-content')
    <section class="section wrap split" id="founders-story" aria-labelledby="founders-story-title">
        <h2 id="founders-story-title">Why I started {{ config('foundation.name_en') }}</h2>
        <div class="prose">
            <p class="lead">I learned to read around Grade 1, growing up in a rural village in Cambodia. I wanted to read more, but my family could rarely afford books. The library at my primary school had only a few to choose from.</p>
            <p>That’s why I started {{ config('foundation.name_en') }}. I’m now setting up a library in my village and working to bring books and library materials to the primary school I went to.</p>
            <p>I’m also working to help children whose families struggle to pay for textbooks and other study materials. I know how much it matters to have a book you can take home and read.</p>
            <p><a class="text-link" href="{{ route('founders') }}">Meet our founders <span aria-hidden="true">→</span></a></p>
            <p class="signature">The founder, {{ config('foundation.name_en') }}</p>
        </div>
    </section>

    <section class="section tint" aria-labelledby="now-title">
        <div class="wrap media">
            <div class="prose">
                <h2 id="now-title">What we’re doing now</h2>
                <p>Our work is ongoing in three areas:</p>
                <ul>
                    <li><strong>Village library:</strong> setting up a reading room where children can read and borrow books.</li>
                    <li><strong>School books:</strong> asking teachers what is missing and looking for those books.</li>
                    <li><strong>Study materials:</strong> working to help students from poor families get textbooks, notebooks, and pencils.</li>
                </ul>
                <p><a class="text-link" href="{{ route('impact') }}">See our work now <span aria-hidden="true">→</span></a></p>
            </div>
            @include('partials.photo', [
                'name' => 'about-us',
                'alt' => '',
                'loading' => 'eager',
                'fallback' => [
                    'src' => 'foundation/village-library-concept.webp',
                    'alt' => 'Illustration of a wooden village reading room with low bookshelves, stools, and open storybooks on a table',
                    'caption' => 'Concept illustration of the village library.',
                ],
            ])
        </div>
    </section>

    <section class="section wrap" aria-labelledby="approach-title">
        <div class="section-head">
            <h2 id="approach-title">How we work</h2>
        </div>
        <div class="card-grid card-grid-2">
            <article class="card">
                <h3>Ask before we buy</h3>
                <p>Teachers know which grades are short of books, and children know what they like to read. Their answers guide what we collect.</p>
            </article>
            <article class="card">
                <h3>Start small</h3>
                <p>We work in one village and with one primary school, so we can learn what works there first.</p>
            </article>
            <article class="card">
                <h3>Let books go home</h3>
                <p>We want children to borrow books, share them with their families, and come back for more.</p>
            </article>
            <article class="card">
                <h3>Be clear about progress</h3>
                <p>We’ll say what is under way and what is finished, and share opening details when the library is ready.</p>
            </article>
        </div>
    </section>

    <section class="section wrap rule-top split" aria-labelledby="details-title">
        <h2 id="details-title">Foundation details</h2>
        <dl class="facts">
            <div><dt>Name</dt><dd><span lang="km">{{ config('foundation.name') }}</span><br>{{ config('foundation.name_en') }}</dd></div>
            <div><dt>Registration ID</dt><dd>{{ config('foundation.registration_id') }}</dd></div>
            <div><dt>Main office</dt><dd>Phnom Penh, Cambodia</dd></div>
            <div><dt>Focus</dt><dd>A village library, books, and study materials for students from poor families</dd></div>
            @if (config('foundation.contact_email'))
                <div><dt>Email</dt><dd><a href="mailto:{{ config('foundation.contact_email') }}">{{ config('foundation.contact_email') }}</a></dd></div>
            @endif
        </dl>
    </section>

    <section class="section wrap rule-top" aria-labelledby="supporters-title">
        <h2 id="supporters-title">Our supporters</h2>
        <ul class="supporter-logos" role="list">
            <li><img src="{{ asset('foundation/supporters/moeys.svg') }}" alt="Cambodia Ministry of Education, Youth and Sport (MoEYS)" loading="lazy"></li>
            <li><img src="{{ asset('foundation/supporters/aba-bank.png') }}" alt="ABA Bank" loading="lazy"></li>
            <li><img src="{{ asset('foundation/supporters/smart.png') }}" alt="Smart Axiata" loading="lazy"></li>
            <li><img src="{{ asset('foundation/supporters/adb.png') }}" alt="Asian Development Bank (ADB)" loading="lazy"></li>
            <li><span class="supporter-name">The Asia Foundation</span></li>
        </ul>
    </section>

    @include('partials.donation')
@endsection
