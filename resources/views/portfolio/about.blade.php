@extends('layouts.portfolio')

@section('title', 'About')

@section('content')
    <div id="about-page" class="about-page">
        <header class="about-hero relative overflow-hidden border-b border-line">
            <div class="about-hero__mesh pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="about-hero__beam pointer-events-none absolute left-1/2 top-0 h-[1px] w-[min(100%,48rem)] -translate-x-1/2 bg-gradient-to-r from-transparent via-meridian/40 to-transparent" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-16 pt-14 sm:px-6 sm:pb-20 sm:pt-20 lg:pb-24 lg:pt-24">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-start lg:gap-10 xl:gap-14">
                    <div class="lg:col-span-7 xl:col-span-7">
                        <p
                            class="about-reveal font-display text-sm font-bold uppercase tracking-[0.25em] text-meridian"
                            data-reveal
                        >
                            {{ config('module.about_us.about') }}
                        </p>
                        <h1
                            class="about-reveal about-reveal--d1 font-display mt-5 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight text-ink sm:text-5xl lg:text-6xl"
                            data-reveal
                        >
                            <span class="about-hero__gradient">{{ config('module.about_us.about_heading_title') }}</span>
                            <span class="block text-ink">{{ config('module.about_us.about_heading_sub_title') }}</span>
                        </h1>
                        <p
                            class="about-reveal about-reveal--d2 mt-8 max-w-2xl text-lg leading-relaxed text-ink-muted sm:text-xl"
                            data-reveal
                        >
                            {{ $profile->summary }}
                        </p>
                        <div
                            class="about-reveal about-reveal--d3 mt-10 flex flex-wrap items-center gap-6 text-sm text-ink-muted"
                            data-reveal
                        >
                            <span class="inline-flex items-center gap-2 rounded-full border border-line bg-paper/80 px-4 py-2 font-medium text-ink shadow-sm backdrop-blur-sm">
                                <span class="about-status-dot" aria-hidden="true"></span>
                                {{ config('module.about_us.about_tag_line_title') }} &amp; {{ config('module.about_us.about_tag_line_sub_title') }}
                            </span>
                            <span class="font-mono text-xs uppercase tracking-widest text-ink-muted/80">{{ config('module.common.location') }}</span>
                        </div>
                    </div>

                    <aside
                        class="about-hero__aside about-reveal about-reveal--d2 lg:col-span-5 xl:col-span-5"
                        data-reveal
                        aria-label="At a glance"
                    >
                        <div class="about-hero__stats relative overflow-hidden rounded-2xl border border-line/90 bg-gradient-to-br from-paper via-paper to-ink/[0.02] p-6 shadow-sm ring-1 ring-ink/[0.04] sm:p-7">
                            <div class="pointer-events-none absolute -right-16 top-0 h-40 w-40 rounded-full bg-meridian/10 blur-3xl" aria-hidden="true"></div>
                            <div class="pointer-events-none absolute -bottom-8 left-0 h-32 w-32 rounded-full bg-peach/40 blur-3xl" aria-hidden="true"></div>
                            <p class="font-display text-xs font-bold uppercase tracking-[0.2em] text-ink-muted">{{ config('module.about_us.glance_title') }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                            </p>
                            <dl class="mt-6 grid grid-cols-3 gap-3 sm:gap-4">
                                <div class="rounded-xl border border-line/80 bg-paper/70 px-3 py-3 text-center shadow-sm backdrop-blur-sm sm:px-4 sm:py-4">
                                    <dt class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted/80">{{ config('module.common.projects') }}</dt>
                                    <dd class="font-display mt-1 text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $projectCount }}</dd>
                                </div>
                                <div class="rounded-xl border border-line/80 bg-paper/70 px-3 py-3 text-center shadow-sm backdrop-blur-sm sm:px-4 sm:py-4">
                                    <dt class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted/80">{{ config('module.common.roles') }}</dt>
                                    <dd class="font-display mt-1 text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $experienceCount }}</dd>
                                </div>
                                <div class="rounded-xl border border-line/80 bg-paper/70 px-3 py-3 text-center shadow-sm backdrop-blur-sm sm:px-4 sm:py-4">
                                    <dt class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted/80">{{ config('module.common.skills') }}</dt>
                                    <dd class="font-display mt-1 text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $skillCount }}</dd>
                                </div>
                            </dl>
                            <div class="mt-6 flex flex-col gap-2 border-t border-line/70 pt-5 text-sm font-semibold">
                                <a href="{{ route('projects') }}" class="about-hero__link flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-ink transition-colors hover:bg-ink/[0.04]">
                                    <span>{{ config('module.common.browse_project') }}</span>
                                    <span class="text-meridian" aria-hidden="true">→</span>
                                </a>
                                <a href="{{ route('experience') }}" class="about-hero__link flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-ink transition-colors hover:bg-ink/[0.04]">
                                    <span>{{ config('module.common.experience_timeline') }}</span>
                                    <span class="text-meridian" aria-hidden="true">→</span>
                                </a>
                                <a href="{{ route('contact') }}" class="about-hero__link flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-ink transition-colors hover:bg-ink/[0.04]">
                                    <span>{{ config('module.common.get_in_touch') }}</span>
                                    <span class="text-meridian" aria-hidden="true">→</span>
                                </a>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </header>

        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
            <div class="grid gap-14 lg:grid-cols-12 lg:gap-12 xl:gap-16">
                <aside class="space-y-10 lg:col-span-5 lg:self-start xl:col-span-4 xl:space-y-12">
                    <div class="about-reveal lg:sticky lg:top-24 xl:top-28" data-reveal>
                        <div class="space-y-10">
                            <div class="about-portrait-frame relative">
                                <div class="about-portrait-frame__glow pointer-events-none absolute -inset-1 rounded-[2.1rem] bg-gradient-to-br from-meridian/25 via-transparent to-peach/30 opacity-80 blur-xl" aria-hidden="true"></div>
                                @include('partials.portrait-showcase', ['variant' => 'about'])
                            </div>

                            <div class="about-contact-card group relative overflow-hidden rounded-2xl border border-line/90 bg-paper/75 p-6 shadow-xl backdrop-blur-md transition duration-500 hover:border-meridian/25 hover:shadow-2xl">
                        <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-meridian/15 blur-3xl transition duration-700 group-hover:scale-125" aria-hidden="true"></div>
                        <p class="font-display text-xs font-bold uppercase tracking-[0.2em] text-ink-muted">Contact</p>
                        <ul class="relative mt-5 space-y-1">
                            <li>
                                <a
                                    href="mailto:{{ $profile->email }}"
                                    class="about-contact-row flex items-start gap-4 rounded-xl p-3 text-sm transition-colors hover:bg-ink/[0.04]"
                                >
                                    <span class="about-contact-icon text-meridian">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <span>
                                        <span class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">{{ config('module.common.email') }}</span>
                                        <span class="mt-0.5 block font-medium text-ink">{{ $profile->email }}</span>
                                    </span>
                                </a>
                            </li>
                            @if ($profile->phone)
                                <li>
                                    <a
                                        href="tel:{{ preg_replace('/\D+/', '', $profile->phone) }}"
                                        class="about-contact-row flex items-start gap-4 rounded-xl p-3 text-sm transition-colors hover:bg-ink/[0.04]"
                                    >
                                        <span class="about-contact-icon text-meridian">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                        </span>
                                        <span>
                                            <span class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">{{ config('module.common.phone') }}</span>
                                            <span class="mt-0.5 block font-medium text-ink">{{ $profile->phone }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endif
                            <li class="flex items-start gap-4 rounded-xl p-3 text-sm">
                                <span class="about-contact-icon shrink-0 text-meridian">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">{{ config('module.common.location_title') }}</span>
                                    <span class="mt-0.5 block leading-relaxed text-ink">{{ $profile->address }}</span>
                                </span>
                            </li>
                        </ul>
                            </div>
                        </div>
                    </div>
                </aside>

                <div class="lg:col-span-7 xl:col-span-8">
                    @php
                        $labels = [
                            'core'              => config('module.about_us.core'),
                            'task_management'   => config('module.about_us.task_management'),
                            'deployment'        => config('module.about_us.deployment'),
                            'ai'                => config('module.about_us.ai'),
                            'language'          => config('module.about_us.language'),
                            'hobby'             => config('module.about_us.hobby'),
                        ];
                    @endphp

                    <div class="space-y-12 lg:space-y-16">
                        @foreach ($labels as $key => $label)
                            @continue(!$skillGroups->has($key))
                            <section class="about-skill-block about-reveal" data-reveal>
                                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line/80 pb-4">
                                    <h2 class="font-display text-xl font-bold tracking-tight text-ink sm:text-2xl">
                                        {{ $label }}
                                    </h2>
                                    <span class="font-mono text-xs text-ink-muted/70">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="about-chips mt-6 flex flex-wrap gap-2.5">
                                    @foreach ($skillGroups->get($key) as $skill)
                                        <span
                                            class="about-chip"
                                            style="--stagger: {{ $loop->index }}"
                                        >
                                            {{ $skill->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </section>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
