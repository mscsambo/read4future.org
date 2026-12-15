<ul role="list">
    @foreach ($items as [$label, $page, $anchor])
        <li><a href="{{ route($page) }}{{ $anchor }}" @if ($anchor === '' && request()->routeIs($page)) aria-current="page" @endif>{{ $label }}</a></li>
    @endforeach
</ul>
