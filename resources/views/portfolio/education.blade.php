@extends('layouts.portfolio')

@section('title', 'Education')

@section('content')
    <div id="education-page" class="education-page">
        <header class="education-hero relative overflow-hidden border-b border-line">
            <div class="about-hero__mesh pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute left-1/2 top-0 h-[1px] w-[min(100%,48rem)] -translate-x-1/2 bg-gradient-to-r from-transparent via-meridian/40 to-transparent" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-14 pt-14 sm:px-6 sm:pb-16 sm:pt-20 lg:pb-20 lg:pt-24">
                <p class="about-reveal font-display text-sm font-bold uppercase tracking-[0.25em] text-meridian" data-reveal>{{ config('module.education.education') }}</p>
                <h1 class="about-reveal about-reveal--d1 font-display mt-5 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl" data-reveal>
                    <span class="about-hero__gradient">{{ config('module.education.education_heading_title') }}</span>
                </h1>
                <p class="about-reveal about-reveal--d2 mt-8 max-w-2xl text-lg leading-relaxed text-ink-muted sm:text-xl" data-reveal>
                    {{ config('module.education.education_heading_sub_title') }}
                </p>
            </div>
        </header>

        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
            <div class="education-deco pointer-events-none absolute -right-20 top-10 h-72 w-72 rounded-full bg-meridian/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative space-y-10 lg:space-y-14">
                @foreach ($educations as $edu)
                    <article
                        class="edu-card about-reveal group relative overflow-hidden rounded-3xl border border-line/90 bg-gradient-to-br from-paper via-paper to-ink/[0.02] p-8 shadow-lg ring-1 ring-ink/[0.05] sm:p-12"
                        data-reveal
                        style="--stagger: {{ $loop->index }}"
                    >
                        <div class="edu-card__sheen pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></div>
                        <div class="edu-card__accent pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-meridian via-rose-400 to-meridian opacity-90" aria-hidden="true"></div>

                        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-start lg:justify-between">
                            <div class="flex gap-5">
                                <div class="edu-card__seal flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-meridian/20 bg-meridian/8 text-meridian shadow-inner ring-1 ring-meridian/15">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-2.172-1.134a2.25 2.25 0 00-1.656 0L3 9l9 5z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-mono text-[11px] font-bold uppercase tracking-[0.2em] text-ink-muted">{{ config('module.education.degree_title') }}</p>
                                    <h2 class="font-display mt-2 text-2xl font-bold tracking-tight text-ink transition-colors duration-300 group-hover:text-meridian sm:text-3xl">
                                        {{ $edu->degree }}
                                    </h2>
                                    <p class="mt-3 text-lg font-semibold text-meridian">{{ $edu->institution }}</p>
                                    @if ($edu->location)
                                        <p class="mt-1 flex items-center gap-2 text-sm text-ink-muted">
                                            <svg class="h-4 w-4 shrink-0 text-meridian/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            {{ $edu->location }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="edu-card__dates shrink-0 rounded-2xl border border-line/80 bg-paper/95 px-6 py-5 text-center shadow-inner lg:min-w-[14rem] lg:text-left">
                                <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-ink-muted">{{ config('module.common.duration') }}</p>
                                <p class="mt-2 font-display text-lg font-bold tabular-nums text-ink">
                                    {{ $edu->start_date->format('M Y') }}
                                    <span class="text-ink-muted"> — </span>
                                    {{ $edu->end_date?->format('M Y') }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach

                <article class="edu-card about-reveal group relative overflow-hidden rounded-3xl border border-line/90 bg-gradient-to-br from-paper via-paper to-ink/[0.02] p-8 shadow-lg ring-1 ring-ink/[0.05] sm:p-12" data-reveal>
                    <div class="edu-card__sheen pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></div>
                    <div class="edu-card__accent pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-meridian via-rose-400 to-meridian opacity-90" aria-hidden="true"></div>

                    <div class="relative flex flex-col gap-8 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0">
                            <p class="flex items-center gap-2 font-mono text-[11px] font-bold uppercase tracking-[0.2em] text-ink-muted">
                                {{ config('module.education.publish_paper') }}
                            </p>
                            <h2 class="font-display mt-2 text-2xl font-bold tracking-tight text-ink transition-colors duration-300 group-hover:text-meridian sm:text-3xl">
                                {{ config('module.education.paper_title') }}
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted sm:text-base">
                                {{ config('module.education.paper_sub_title') }}
                            </p>
                            <p class="mt-3 text-sm font-semibold text-meridian">
                                {{ config('module.education.paper_id') }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            <a
                                href="https://www.ijtsrd.com/papers/ijtsrd15933.pdf"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-full bg-meridian px-6 py-3 text-sm font-bold text-paper shadow-lg shadow-meridian/30 ring-1 ring-white/10 transition hover:bg-meridian-dim"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l4-4m-4 4l-4-4M4 21h16" />
                                </svg>
                                {{ config('module.education.download_pdf_btn') }}
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
@endsection
