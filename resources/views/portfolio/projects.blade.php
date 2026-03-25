@extends('layouts.portfolio')

@section('title', 'Projects')

@section('content')
    @php
        $categoryLabels = [
            'laravel'       => config('module.project.laravel_title'),
            'codeigniter'   => config('module.project.codeigniter_title'),
            'core_php'      => config('module.project.core_php_title'),
            'other'         => config('module.project.other_title'),
        ];
        $categoryAccent = [
            'laravel' => ['from' => 'from-red-600', 'to' => 'to-rose-500', 'ring' => 'ring-red-500/25', 'border' => 'border-red-500/35', 'glow' => 'rgba(196, 30, 58, 0.35)'],
            'codeigniter' => ['from' => 'from-sky-600', 'to' => 'to-blue-600', 'ring' => 'ring-sky-500/25', 'border' => 'border-sky-500/35', 'glow' => 'rgba(14, 165, 233, 0.35)'],
            'core_php' => ['from' => 'from-amber-600', 'to' => 'to-orange-500', 'ring' => 'ring-amber-500/25', 'border' => 'border-amber-500/35', 'glow' => 'rgba(245, 158, 11, 0.35)'],
            'other' => ['from' => 'from-violet-600', 'to' => 'to-fuchsia-500', 'ring' => 'ring-violet-500/25', 'border' => 'border-violet-500/35', 'glow' => 'rgba(139, 92, 246, 0.35)'],
        ];
        $totalProjects = $groupedProjects->sum(fn ($g) => $g->count());
        $categoryCount = $groupedProjects->count();
    @endphp

    <div id="projects-page" class="projects-page">
        <header class="projects-hero relative overflow-hidden border-b border-line">
            <div class="about-hero__mesh pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute left-1/2 top-0 h-[1px] w-[min(100%,48rem)] -translate-x-1/2 bg-gradient-to-r from-transparent via-meridian/40 to-transparent" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-14 pt-14 sm:px-6 sm:pb-20 sm:pt-20 lg:pb-24 lg:pt-24">
                <p class="about-reveal font-display text-sm font-bold uppercase tracking-[0.25em] text-meridian" data-reveal>{{ config('module.common.portfolio') }}</p>
                <h1 class="about-reveal about-reveal--d1 font-display mt-5 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl" data-reveal>
                    <span class="about-hero__gradient">{{ config('module.project.selected_work') }}</span>
                </h1>
                <p class="about-reveal about-reveal--d2 mt-8 max-w-2xl text-lg leading-relaxed text-ink-muted sm:text-xl" data-reveal>
                    {{ config('module.project.project_heading') }}
                </p>
                <div class="about-reveal about-reveal--d3 mt-10 flex flex-wrap items-center gap-4" data-reveal>
                    <div class="projects-stat rounded-2xl border border-line/90 bg-paper/80 px-5 py-4 shadow-sm backdrop-blur-sm">
                        <p class="font-mono text-3xl font-bold tabular-nums text-ink">{{ $totalProjects }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-ink-muted">{{ config('module.project.project_shipped') }}</p>
                    </div>
                    <div class="projects-stat rounded-2xl border border-line/90 bg-paper/80 px-5 py-4 shadow-sm backdrop-blur-sm">
                        <p class="font-mono text-3xl font-bold tabular-nums text-ink">{{ $categoryCount }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-ink-muted">{{ config('module.project.technology_group') }}</p>
                    </div>
                </div>

                <nav class="about-reveal about-reveal--d3 mt-10 flex flex-wrap gap-2" data-reveal aria-label="Jump to category">
                    @foreach ($categoryLabels as $slug => $heading)
                        @continue(!$groupedProjects->has($slug))
                        <a
                            href="#cat-{{ $slug }}"
                            class="projects-jump inline-flex items-center gap-2 rounded-full border border-line bg-paper/90 px-4 py-2 text-sm font-semibold text-ink-muted transition hover:border-meridian/35 hover:text-ink"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-gradient-to-r {{ $categoryAccent[$slug]['from'] }} {{ $categoryAccent[$slug]['to'] }}"></span>
                            {{ $heading }}
                            <span class="font-mono text-xs text-ink-muted/80">{{ $groupedProjects->get($slug)->count() }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </header>

        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
            <div class="space-y-24 lg:space-y-32">
                @foreach ($categoryLabels as $slug => $heading)
                    @continue(!$groupedProjects->has($slug))
                    @php
                        $accent = $categoryAccent[$slug] ?? $categoryAccent['laravel'];
                        $projects = $groupedProjects->get($slug);
                    @endphp
                    <section
                        id="cat-{{ $slug }}"
                        class="projects-section about-reveal scroll-mt-28"
                        data-reveal
                    >
                        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                            <div class="relative">
                                <p class="pointer-events-none select-none font-display text-7xl font-extrabold leading-none text-ink/[0.04] sm:text-8xl" aria-hidden="true">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </p>
                                <div class="relative -mt-6 sm:-mt-10">
                                    <div class="inline-flex items-center gap-3">
                                        <span class="h-10 w-1.5 rounded-full bg-gradient-to-b {{ $accent['from'] }} {{ $accent['to'] }} shadow-lg shadow-black/10"></span>
                                        <h2 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                                            {{ $heading }}
                                        </h2>
                                    </div>
                                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-muted">
                                        @switch($slug)
                                            @case('laravel')
                                                {{ config('module.project.laravel_group_tagline') }}
                                                @break
                                            @case('codeigniter')
                                                {{ config('module.project.codeigniter_group_tagline') }}
                                                @break
                                            @case('core_php')
                                                {{ config('module.project.core_php_group_tagline') }}
                                                @break
                                            @default
                                                {{ config('module.project.other_group_tagline') }}
                                        @endswitch
                                    </p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-3 rounded-2xl border border-line/80 bg-paper/70 px-4 py-3 text-sm text-ink-muted shadow-sm backdrop-blur-sm sm:flex-col sm:items-end">
                                <span class="font-mono text-xs uppercase tracking-widest text-ink-muted/70">{{ config('module.project.total_title') }}</span>
                                <span class="font-display text-2xl font-bold tabular-nums text-ink">{{ $projects->count() }}</span>
                            </div>
                        </div>

                        <ul class="projects-grid mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                            @foreach ($projects as $project)
                                <li
                                    class="projects-card group relative {{ $loop->first ? 'sm:col-span-2 lg:col-span-2' : '' }}"
                                    style="--stagger: {{ $loop->index }}; --card-glow: {{ $accent['glow'] }}"
                                >
                                    <div class="projects-card__inner relative h-full overflow-hidden rounded-2xl border border-line/90 bg-gradient-to-br from-paper via-paper to-ink/[0.02] p-6 shadow-sm ring-1 ring-ink/[0.04] transition duration-500 will-change-transform">
                                        <div class="projects-card__shine pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></div>
                                        <div
                                            class="pointer-events-none absolute left-0 top-0 h-full w-1 bg-gradient-to-b {{ $accent['from'] }} {{ $accent['to'] }} opacity-90 transition duration-500 group-hover:w-1.5"
                                            aria-hidden="true"
                                        ></div>
                                        <div class="relative flex items-start justify-between gap-4">
                                            <span class="projects-card__index font-mono text-[11px] font-semibold uppercase tracking-[0.2em] text-ink-muted/70">
                                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="rounded-full border border-line/80 bg-paper/80 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-ink-muted backdrop-blur-sm">
                                                {{ $heading }}
                                            </span>
                                        </div>
                                        <p class="projects-card__title relative mt-5 font-display text-lg font-bold leading-snug text-ink transition duration-300 group-hover:text-meridian sm:text-xl {{ $loop->first ? 'sm:text-2xl' : '' }}">
                                            {{ $project->title }}
                                        </p>
                                        @if ($project->stack)
                                            <p class="relative mt-3 text-sm leading-relaxed text-ink-muted">
                                                {{ $project->stack }}
                                            </p>
                                        @endif
                                        <div class="relative mt-6 flex items-center justify-between gap-3 border-t border-line/60 pt-4 text-xs font-semibold text-ink-muted">
                                            <span class="inline-flex items-center gap-2">
                                                <span class="h-1.5 w-8 rounded-full bg-gradient-to-r {{ $accent['from'] }} {{ $accent['to'] }} opacity-70"></span>
                                                {{ config('module.common.stack') }}
                                            </span>
                                            <span class="translate-x-0 opacity-70 transition duration-300 group-hover:translate-x-1 group-hover:opacity-100" aria-hidden="true">→</span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        </div>
    </div>
@endsection
