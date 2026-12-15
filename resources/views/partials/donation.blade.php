<section class="donation section" id="donate" aria-labelledby="donation-title">
    <div class="wrap donation-inner">
        <div>
            <h2 id="donation-title">Help put books on the shelves</h2>
            <p>Donations can help pay for library books, textbooks, and study materials for students from poor families.</p>
        </div>
        @if (config('foundation.donation_url'))
            <a class="button button-light" href="{{ config('foundation.donation_url') }}">Donate <span aria-hidden="true">↗</span></a>
        @else
            <a class="button button-light" href="{{ route('contact', ['topic' => 'donation']) }}#message">Ask how to donate <span aria-hidden="true">→</span></a>
        @endif
    </div>
</section>
