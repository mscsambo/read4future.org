{{-- Shows the link set in config/foundation.php, or public/foundation/photos/{name}.jpg, .jpeg, .png or .webp. The empty space is never shown in production. --}}
@php
    $photo = \App\Support\PhotoUrl::from(config("foundation.photos.{$name}"));
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $type) {
        if (! $photo && is_file(public_path("foundation/photos/{$name}.{$type}"))) {
            $path = "foundation/photos/{$name}.{$type}";
            $photo = asset($path).'?v='.filemtime(public_path($path));
        }
    }
@endphp
@if ($photo)
    <div class="photo">
        <img src="{{ $photo }}" alt="{{ $alt }}" loading="{{ $loading ?? 'lazy' }}" referrerpolicy="no-referrer">
    </div>
@elseif (isset($fallback))
    <figure class="figure">
        <img src="{{ asset($fallback['src']) }}" alt="{{ $fallback['alt'] }}" loading="{{ $loading ?? 'lazy' }}">
        <figcaption>{{ $fallback['caption'] }}</figcaption>
    </figure>
@elseif (! app()->isProduction())
    <div class="photo photo-empty">
        <p><strong>Photo space</strong><br>Paste your share link in<br><code>config/foundation.php</code><br>next to <code>{{ $name }}</code><br>Best size: 1200 × 800 pixels</p>
    </div>
@endif
