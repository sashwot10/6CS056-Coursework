@props(['title' => null])

@php
    // One list for both navigations. A null route means the page is not built yet.
    // "icon" is the path of a 24 x 24 SVG icon.
    // "active" lists other routes that also highlight the item.
    $navItems = [
        [
            'label' => 'Home',
            'route' => 'home',
            'icon' => 'M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z',
        ],
        [
            'label' => 'Explore',
            'route' => null,
            'icon' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0zM16 8l-2 6-6 2 2-6z',
        ],
        [
            'label' => 'Saved',
            'route' => null,
            'icon' => 'M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z',
        ],
        [
            'label' => 'Trips',
            'route' => null,
            'icon' => 'M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zM16 2v4M8 2v4M3 10h18',
        ],
        [
            'label' => 'Account',
            'route' => 'account',
            'active' => ['login', 'register'],
            'icon' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0zM15 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM7 20.7V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.7',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | ' : '' }}Trek Chhaldim Nepal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Khand:wght@600&family=Mukta:wght@400;500;600&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page font-sans text-ink antialiased">
    {{-- Top navigation: tablet and desktop --}}
    <header class="hidden border-b border-line bg-white md:block">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-6">
            <a href="{{ route('home') }}" class="font-heading text-2xl font-semibold">Trek Chhaldim Nepal</a>

            <nav aria-label="Main">
                <ul class="flex gap-6">
                    @foreach ($navItems as $item)
                        @php
                            $isCurrent = $item['route'] && request()->routeIs($item['route'], ...$item['active'] ?? []);
                        @endphp
                        <li>
                            @if ($item['route'])
                                <a href="{{ route($item['route']) }}"
                                    @if ($isCurrent) aria-current="page" @endif
                                    class="font-medium text-muted decoration-primary decoration-2 underline-offset-8 aria-[current=page]:text-primary aria-[current=page]:underline">
                                    {{ $item['label'] }}
                                </a>
                            @else
                                <span class="font-medium text-muted">{{ $item['label'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    {{-- The bottom padding keeps content clear of the fixed bottom navigation --}}
    <main class="mx-auto max-w-5xl px-5 pt-6 pb-24 md:px-6 md:pb-8">
        {{ $slot }}
    </main>

    {{-- Bottom navigation: mobile --}}
    <nav aria-label="Main" class="fixed inset-x-0 bottom-0 border-t border-line bg-white md:hidden">
        <ul class="grid h-20 grid-cols-5">
            @foreach ($navItems as $item)
                @php
                    $isCurrent = $item['route'] && request()->routeIs($item['route'], ...$item['active'] ?? []);
                    $tag = $item['route'] ? 'a' : 'span';
                @endphp
                <li>
                    <{{ $tag }}
                        @if ($item['route']) href="{{ route($item['route']) }}" @endif
                        @if ($isCurrent) aria-current="page" @endif
                        class="flex h-full flex-col items-center justify-center gap-1 text-xs font-medium text-muted aria-[current=page]:text-primary">
                        <span @class(['flex h-8 w-16 items-center justify-center rounded-full', 'bg-primary-tint' => $isCurrent])>
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $item['icon'] }}" />
                            </svg>
                        </span>
                        {{ $item['label'] }}
                    </{{ $tag }}>
                </li>
            @endforeach
        </ul>
    </nav>
</body>
</html>
