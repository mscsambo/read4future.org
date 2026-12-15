@extends('page')

@section('title', 'Our Impact')
@section('description', 'See the work '.config('foundation.name_en').' is doing on a village library, school books, and study materials for students from poor families.')
@section('intro', 'Our work is under way on the village library, books for the primary school, and study materials for students from poor families.')

@section('page-content')
    <section class="section wrap" aria-labelledby="impact-title">
        <div class="section-head">
            <h2 id="impact-title">What we’re working to change</h2>
        </div>
        <div class="table-scroll" tabindex="0" role="region" aria-labelledby="impact-title">
            <table>
                <thead>
                    <tr><th scope="col">For</th><th scope="col">What we want to see</th><th scope="col">What we’ll count</th></tr>
                </thead>
                <tbody>
                    <tr><th scope="row">Children</th><td>They can walk to a library and borrow a book to read at home.</td><td>Books on the shelves and books borrowed</td></tr>
                    <tr><th scope="row">Teachers</th><td>They have enough reading books and textbooks to use in class.</td><td>Books requested and books delivered to the school</td></tr>
                    <tr><th scope="row">Students from poor families</th><td>They have the study materials they need, even when their families find the cost hard to cover.</td><td>Students who received study materials</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="section tint" aria-labelledby="progress-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="progress-title">Our work now</h2>
            </div>
            <dl class="facts facts-status">
                <div><dt>Village library</dt><dd><span class="status">Ongoing</span> We’re working to set up the library and collect children’s books in Khmer and English.</dd></div>
                <div><dt>Primary school books</dt><dd><span class="status">Ongoing</span> Teachers’ requests guide which books we look for.</dd></div>
                <div><dt>Study materials for students</dt><dd><span class="status">Ongoing</span> We’re working to help students whose families struggle to pay. How many we can reach depends on donations.</dd></div>
            </dl>
        </div>
    </section>

    <section class="section wrap split" aria-labelledby="reporting-title">
        <h2 id="reporting-title">How we’ll share results</h2>
        <div class="prose">
            <p>As the work continues, we’ll use this page to show what has been given, where it went, and what is still needed.</p>
            <p>You can <a href="{{ route('contact') }}">contact us</a> at any time with a question about our work.</p>
        </div>
    </section>

    @include('partials.donation')
@endsection
