@php
    $links = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'About'],
        ['route' => 'projects', 'label' => 'Projects'],
        ['route' => 'experience', 'label' => 'Experience'],
        ['route' => 'education', 'label' => 'Education'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-line/80 bg-paper/80 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
        <a href="{{ route('home') }}" class="font-display text-lg font-bold tracking-tight text-ink">
            {{ config('module.common.hl') }}<span class="text-meridian">.</span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Primary">
            @foreach ($links as $link)
                <a
                    href="{{ route($link['route']) }}"
                    class="rounded-full px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs($link['route']) ? 'bg-ink text-paper' : 'text-ink-muted hover:text-ink' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <details class="group relative md:hidden">
            <summary class="list-none cursor-pointer rounded-full border border-line bg-paper px-4 py-2 text-sm font-semibold text-ink shadow-sm">
                Menu
            </summary>
            <div class="absolute right-0 mt-2 w-52 rounded-2xl border border-line bg-paper p-2 shadow-xl">
                @foreach ($links as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs($link['route']) ? 'bg-ink text-paper' : 'text-ink-muted hover:bg-paper-dark/5 hover:text-ink' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
        </details>
    </div>
</header>
