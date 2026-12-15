@php
    $sendFromSite = config('foundation.contact_form_enabled') && config('foundation.contact_email');
    $email = config('foundation.contact_email');
    $topic = request()->query('topic');
    $subject = [
        'donation' => 'Donation inquiry',
        'books' => 'Donating books',
        'supplies' => 'Contributing study materials',
        'volunteer' => 'Volunteering',
    ][is_string($topic) ? $topic : ''] ?? '';
@endphp

<section class="section wrap contact-message" id="message" aria-labelledby="message-title">
    <div>
        <h2>Contact details</h2>
        <p class="contact-name"><span lang="km">{{ config('foundation.name') }}</span><br>{{ config('foundation.name_en') }}</p>
        @include('partials.contact-details')
    </div>
    <div class="form-panel">
        <h2 id="message-title">Send us a message</h2>
        @if (session('contact_status'))
            <p class="form-notice" role="status">{{ session('contact_status') }}</p>
        @endif
        @if ($errors->any())
            <div class="form-notice form-notice-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($email)
            <form class="contact-form" method="post" action="{{ route('contact.send') }}" @unless ($sendFromSite) data-compose-email="{{ $email }}" @endunless>
                @csrf
                <div class="contact-form-row">
                    <label>
                        Your name
                        <input name="name" autocomplete="name" required maxlength="100" value="{{ old('name') }}">
                    </label>
                    <label>
                        Your email
                        <input type="email" name="email" autocomplete="email" required maxlength="254" value="{{ old('email') }}">
                    </label>
                </div>
                <label>
                    Subject
                    <input name="subject" required maxlength="120" value="{{ old('subject', $subject) }}">
                </label>
                <label>
                    Message
                    <textarea name="message" required rows="4" maxlength="2000">{{ old('message') }}</textarea>
                </label>
                <button class="button" type="submit" @disabled(!$sendFromSite)>
                    {{ $sendFromSite ? 'Send message' : 'Open email draft' }} <span aria-hidden="true">↗</span>
                </button>
            </form>
            @unless ($sendFromSite)
                <p class="form-help">Send the draft from your email app, or write directly to <a href="mailto:{{ $email }}">{{ $email }}</a>.</p>
                <p class="form-help" id="email-draft-status" role="status"></p>
                <script src="{{ asset('foundation/contact.js') }}" defer></script>
            @endunless
        @else
            <p>Call <a href="tel:+85511949556">011949556</a> to reach {{ config('foundation.name_en') }}.</p>
        @endif
    </div>
</section>
