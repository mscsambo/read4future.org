@php
    $name = config('foundation.name_en');
    // Each entry is a label and either a page or a list of [label, page, anchor].
    $menu = [
        'Home' => 'home',
        'About Us' => [
            ['Our Story', 'about', ''],
            ['Our Founders', 'founders', ''],
            ['Our Mission', 'mission', ''],
            ['Our Supporters', 'about', '#supporters-title'],
            ['Common Questions', 'questions', ''],
        ],
        'What We Do' => [
            ['Our Programmes', 'programs', ''],
            ['Village Library', 'programs', '#library'],
            ['Village Library Activities', 'library-activities', ''],
            ['School Books', 'programs', '#school'],
            ['Study Materials', 'programs', '#supplies'],
        ],
        'Our Impact' => 'impact',
        'Get Involved' => [
            ['Ways to Help', 'involved', ''],
            ['Share Books', 'involved', '#books'],
            ['Give Study Materials', 'involved', '#supplies'],
            ['Volunteer', 'involved', '#time'],
        ],
        'Contact' => 'contact',
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', $name.' is working on a village library, books for the local primary school, and study materials for students from poor families.')">
    <meta name="theme-color" content="#f8f6ee">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $name }}">
    <meta property="og:title" content="@yield('title') | {{ $name }}">
    <meta property="og:description" content="@yield('description', $name.' is working on a village library, books for the local primary school, and study materials for students from poor families.')">
    <meta property="og:image" content="{{ asset('foundation/village-library-concept.webp') }}">
    <title>@yield('title') | {{ $name }}</title>
    <link rel="icon" href="{{ asset('foundation/icon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('foundation/icon-touch.png') }}">
    <link rel="stylesheet" href="{{ asset('foundation/site.css') }}?v={{ filemtime(public_path('foundation/site.css')) }}">
    <script src="{{ asset('foundation/site.js') }}?v={{ filemtime(public_path('foundation/site.js')) }}" defer></script>
</head>
<body id="top">
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">
        <div class="wrap header-inner">
            @include('partials.brand')
            <button class="menu-button" type="button" aria-expanded="false" aria-controls="main-nav" hidden>Menu</button>
            <nav class="main-nav" id="main-nav" aria-label="Main">
                @foreach ($menu as $label => $target)
                    @if (is_array($target))
                        <details class="nav-group">
                            <summary @class(['is-current' => request()->routeIs(...array_column($target, 1))])>{{ $label }}</summary>
                            @include('partials.menu-items', ['items' => $target])
                        </details>
                    @else
                        <a href="{{ route($target) }}" @if (request()->routeIs($target)) aria-current="page" @endif>{{ $label }}</a>
                    @endif
                @endforeach
                <a class="button nav-donate" href="{{ route('involved') }}#donate">Donate</a>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div class="footer-about">
                @include('partials.brand')
                <p>A village library, books for the local primary school, and study materials for students from poor families in rural Cambodia.</p>
            </div>
            <nav class="footer-nav" aria-label="Footer">
                @foreach (array_filter($menu, 'is_array') as $label => $items)
                    <div>
                        <h2>{{ $label }}</h2>
                        @include('partials.menu-items', ['items' => $items])
                    </div>
                @endforeach
            </nav>
            <div>
                <h2>Contact</h2>
                @include('partials.contact-details')
            </div>
        </div>
        <div class="wrap footer-base">
            <small>© {{ date('Y') }} <span lang="km">{{ config('foundation.name') }}</span> ({{ $name }}) · Registration ID: {{ config('foundation.registration_id') }}</small>
            <a href="#top">Back to top <span aria-hidden="true">↑</span></a>
        </div>
    </footer>
</body>
</html>
