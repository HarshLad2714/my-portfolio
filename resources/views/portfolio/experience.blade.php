@extends('layouts.portfolio')

@section('title', 'Experience')

@section('content')
    @php
        $earliestStart = $experiences->min('start_date');
        $yearsInField = $earliestStart ? (int) round($earliestStart->diffInYears(now())) : 0;
    @endphp

    <div id="experience-page" class="experience-page">
        <header class="experience-hero relative overflow-hidden border-b border-line">
            <div class="about-hero__mesh pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute left-1/2 top-0 h-[1px] w-[min(100%,48rem)] -translate-x-1/2 bg-gradient-to-r from-transparent via-meridian/40 to-transparent" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-16 pt-14 sm:px-6 sm:pb-20 sm:pt-20 lg:pb-24 lg:pt-24">
                <p class="about-reveal font-display text-sm font-bold uppercase tracking-[0.25em] text-meridian" data-reveal>{{ config('module.common.career') }}</p>
                <h1 class="about-reveal about-reveal--d1 font-display mt-5 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl" data-reveal>
                    <span class="about-hero__gradient">{{ config('module.experience.experience') }}</span>
                </h1>
                <p class="about-reveal about-reveal--d2 mt-8 max-w-2xl text-lg leading-relaxed text-ink-muted sm:text-xl" data-reveal>
                    {{ config('module.experience.experience_heading_sub_title') }}
                </p>
                <div class="about-reveal about-reveal--d3 mt-10 flex flex-wrap gap-4" data-reveal>
                    <div class="experience-stat rounded-2xl border border-line/90 bg-paper/85 px-5 py-4 shadow-sm backdrop-blur-sm">
                        <p class="font-mono text-3xl font-bold tabular-nums text-ink">{{ $experiences->count() }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-ink-muted">{{ config('module.common.roles') }}</p>
                    </div>
                    <div class="experience-stat rounded-2xl border border-line/90 bg-paper/85 px-5 py-4 shadow-sm backdrop-blur-sm">
                        <p class="font-mono text-3xl font-bold tabular-nums text-ink">{{ max(1, $yearsInField) }}+</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-widest text-ink-muted">{{ config('module.experience.years_field') }}</p>
                    </div>
                </div>
            </div>
        </header>

        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
            <div class="experience-timeline relative" data-experience-timeline>
                <div class="experience-timeline__rail pointer-events-none absolute left-[0.65rem] top-2 hidden h-[calc(100%-1rem)] w-[3px] overflow-hidden rounded-full sm:left-[0.85rem] lg:block" aria-hidden="true">
                    <div class="experience-timeline__rail-fill h-full w-full origin-top scale-y-0 bg-gradient-to-b from-meridian via-meridian/50 to-meridian/20"></div>
                </div>
                <div class="experience-timeline__rail-mobile pointer-events-none absolute left-[0.65rem] top-2 h-[calc(100%-1rem)] w-[3px] rounded-full bg-gradient-to-b from-meridian/80 via-line to-line/40 lg:hidden" aria-hidden="true"></div>

                <ol class="relative space-y-10 lg:space-y-14">
                    @foreach ($experiences as $exp)
                        <li
                            class="experience-item about-reveal relative pl-10 sm:pl-14 lg:pl-16"
                            data-reveal
                            style="--stagger: {{ $loop->index }}"
                        >
                            <div class="experience-node absolute left-0 top-1 z-10 flex h-8 w-8 items-center justify-center sm:left-0.5 sm:top-0.5 lg:left-1">
                                @if ($exp->is_current)
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-meridian/35 opacity-60"></span>
                                @endif
                                <span class="relative flex h-4 w-4 rounded-full border-[3px] border-paper bg-meridian shadow-md ring-2 ring-meridian/25 sm:h-[18px] sm:w-[18px]"></span>
                            </div>

                            <article class="experience-card group relative overflow-hidden rounded-2xl border border-line/90 bg-gradient-to-br from-paper via-paper to-ink/[0.02] p-6 shadow-md ring-1 ring-ink/[0.04] transition duration-500 sm:p-8">
                                <div class="experience-card__sheen pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></div>
                                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if ($exp->is_current)
                                                <span class="inline-flex items-center rounded-full bg-emerald-500/12 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-500/25">
                                                    {{ config('module.experience.current_title') }}
                                                </span>
                                            @endif
                                            <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.2em] text-ink-muted/80">
                                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                        </div>
                                        <h2 class="font-display mt-3 text-xl font-bold leading-snug text-ink transition-colors duration-300 group-hover:text-meridian sm:text-2xl">
                                            {{ $exp->job_title }}
                                        </h2>
                                        <p class="mt-2 text-base font-medium text-meridian">
                                            {{ $exp->company }}@if ($exp->location)<span class="text-ink-muted"> · {{ $exp->location }}</span>@endif
                                        </p>
                                    </div>
                                    <div class="experience-card__dates shrink-0 rounded-xl border border-line/70 bg-paper/90 px-4 py-3 text-right font-mono text-sm font-semibold text-ink shadow-inner sm:min-w-[11rem]">
                                        <span class="block text-[10px] font-bold uppercase tracking-widest text-ink-muted">{{ config('module.experience.timeline') }}</span>
                                        <span class="mt-1 block text-ink">
                                            {{ $exp->start_date->format('M Y') }}
                                            <span class="text-ink-muted"> — </span>
                                            {{ $exp->is_current ? 'Present' : $exp->end_date?->format('M Y') }}
                                        </span>
                                    </div>
                                </div>
                                <ul class="relative mt-6 space-y-3 border-t border-line/70 pt-6">
                                    @foreach ($exp->bullets as $bullet)
                                        <li class="experience-bullet flex gap-3 text-sm leading-relaxed text-ink-muted">
                                            <span class="experience-bullet__mark mt-1.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-meridian/10 text-meridian ring-1 ring-meridian/15" aria-hidden="true">
                                                <svg class="h-3 w-3" viewBox="0 0 12 12" fill="none">
                                                    <path d="M2 6l3 3 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                            <span>{{ $bullet }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
@endsection
