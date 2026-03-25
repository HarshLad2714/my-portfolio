@extends('layouts.portfolio')

@section('title', 'Home')

@section('content')
    <div id="home-page" class="home-page">
        <section class="home-hero portavia-hero-bg relative overflow-hidden border-b border-line">
            <div class="home-hero-grid pointer-events-none absolute inset-0 z-0 opacity-[0.35]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 top-0 z-0 h-96 w-96 rounded-full bg-meridian/10 blur-3xl"></div>

            <div class="relative z-10 mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:items-center lg:gap-16 lg:py-28">
                <div class="order-2 lg:order-1">
                    <p class="home-fade-in font-display text-sm font-bold uppercase tracking-[0.2em] text-meridian" style="--fd: 0">
                        {{ config('module.home.home_location') }}
                    </p>

                    <h1 class="font-display mt-5 text-4xl font-extrabold leading-[1.05] tracking-tight text-ink sm:text-5xl lg:text-6xl xl:text-[3.5rem]">
                        @foreach (explode(' ', $profile->name) as $word)
                            <span class="home-word inline-block overflow-hidden pb-1 align-bottom">
                                <span class="home-word__inner inline-block" style="--wi: {{ $loop->index }}">{{ $word }}</span>
                            </span>@if (! $loop->last)<span class="inline">&nbsp;</span>@endif
                        @endforeach
                    </h1>

                    <p class="home-fade-in mt-5 max-w-xl text-lg text-ink-muted sm:text-xl" style="--fd: 3">
                        {{ $profile->title }}
                    </p>
                    <p class="home-fade-in mt-6 max-w-xl text-base leading-relaxed text-ink-muted" style="--fd: 4">
                        {{ \Illuminate\Support\Str::limit($profile->summary, 240) }}
                    </p>

                    <div class="home-fade-in mt-10 flex flex-wrap gap-4" style="--fd: 5">
                        <a
                            href="{{ route('contact') }}"
                            data-magnetic
                            class="home-magnetic group relative inline-flex overflow-hidden rounded-full bg-meridian px-8 py-3.5 text-sm font-semibold text-paper shadow-lg shadow-meridian/30 ring-1 ring-white/10 transition hover:bg-meridian-dim"
                        >
                            <span class="magnetic__inner home-magnetic__inner relative z-10">{{ config('module.home.lets_talk') }}</span>
                            <span class="pointer-events-none absolute inset-0 translate-y-full bg-white/10 transition duration-300 group-hover:translate-y-0" aria-hidden="true"></span>
                        </a>
                        <a
                            href="{{ route('projects') }}"
                            data-magnetic
                            class="home-magnetic group relative inline-flex overflow-hidden rounded-full border border-ink/12 bg-paper/90 px-8 py-3.5 text-sm font-semibold text-ink shadow-sm backdrop-blur-sm transition hover:border-meridian/35 hover:shadow-md"
                        >
                            <span class="magnetic__inner home-magnetic__inner relative z-10">{{ config('module.home.view_projects') }}</span>
                        </a>
                    </div>

                    @if ($skillGroups->has('core'))
                        @php
                            $coreSkills = $skillGroups->get('core')->take(12);
                        @endphp
                        <div class="home-fade-in relative mt-10 overflow-hidden py-1" style="--fd: 6">
                            <p class="mb-3 font-mono text-[10px] font-bold uppercase tracking-[0.25em] text-ink-muted/80">{{ config('module.home.core_stack') }}</p>
                            <div class="home-marquee relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-16 bg-gradient-to-r from-paper to-transparent"></div>
                                <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 bg-gradient-to-l from-paper to-transparent"></div>
                                <div class="home-marquee__track flex w-max gap-3">
                                    <div class="flex shrink-0 gap-3">
                                        @foreach ($coreSkills as $skill)
                                            <span class="home-skill-pill shrink-0 rounded-full border border-line/90 bg-paper/95 px-4 py-2 text-xs font-semibold text-ink-muted shadow-sm backdrop-blur-sm">
                                                {{ $skill->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                    <div class="flex shrink-0 gap-3" aria-hidden="true">
                                        @foreach ($coreSkills as $skill)
                                            <span class="home-skill-pill shrink-0 rounded-full border border-line/90 bg-paper/95 px-4 py-2 text-xs font-semibold text-ink-muted shadow-sm backdrop-blur-sm">
                                                {{ $skill->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="order-1 flex justify-center lg:order-2 lg:justify-end">
                    <div
                        class="home-portrait perspective-[1400px] lg:perspective-[1800px]"
                        data-home-portrait
                    >
                        <div
                            class="home-tilt-inner will-change-transform transition-transform duration-150 ease-out"
                            data-tilt-inner
                        >
                            @include('partials.portrait-showcase', ['variant' => 'hero'])
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-pillars relative overflow-hidden border-b border-line bg-paper-dark text-paper">
            <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
                <div class="absolute -left-20 top-0 h-72 w-72 rounded-full bg-meridian/25 blur-3xl"></div>
                <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-violet-600/15 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                <div class="grid gap-10 lg:grid-cols-3">
                    <div class="home-pillar about-reveal" data-reveal>
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-paper/15 bg-paper/5 text-meridian">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h10M4 17h16" />
                            </svg>
                        </div>
                        <p class="font-display text-sm font-bold uppercase tracking-widest text-meridian">{{ config('module.home.focus_title') }}</p>
                        <h2 class="font-display mt-3 text-2xl font-bold">{{ config('module.home.backend_scale') }}</h2>
                        <p class="mt-4 text-sm leading-relaxed text-paper/75">
                            {{ config('module.home.backend_scale_sub_title') }}
                        </p>
                    </div>
                    <div class="home-pillar about-reveal" data-reveal>
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-paper/15 bg-paper/5 text-meridian">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <p class="font-display text-sm font-bold uppercase tracking-widest text-meridian">{{ config('module.common.teams') }}</p>
                        <h2 class="font-display mt-3 text-2xl font-bold">{{ config('module.home.leadership') }} &amp; {{ config('module.home.delivery') }}</h2>
                        <p class="mt-4 text-sm leading-relaxed text-paper/75">
                            {{ config('module.home.home_subtitle') }}
                        </p>
                    </div>
                    <div class="home-pillar about-reveal" data-reveal>
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl border border-paper/15 bg-paper/5 text-meridian">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <p class="font-display text-sm font-bold uppercase tracking-widest text-meridian">{{ config('module.home.stack_title') }}</p>
                        <h2 class="font-display mt-3 text-2xl font-bold">{{ config('module.home.modern_ecosystem') }}</h2>
                        <p class="mt-4 text-sm leading-relaxed text-paper/75">
                            {{ config('module.home.home_tagline') }} &amp; {{ config('module.home.digital_ocean') }}.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
