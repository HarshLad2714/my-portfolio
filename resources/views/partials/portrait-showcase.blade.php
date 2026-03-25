@php
    $variant = $variant ?? 'hero';
    $photoUrl = asset($profile->photo_path);
    $isHero = $variant === 'hero';
@endphp

<div class="portavia-showcase {{ $isHero ? 'max-w-md' : 'max-w-sm' }} relative mx-auto w-full">
    <div class="pointer-events-none absolute -inset-16 -z-10 overflow-visible" aria-hidden="true">
        <div class="portavia-blob absolute left-0 top-0 h-64 w-64 -translate-x-1/4 rounded-full bg-rose-mist blur-3xl"></div>
        <div class="portavia-blob portavia-blob--delayed absolute bottom-0 right-0 h-72 w-72 translate-x-1/4 rounded-full bg-peach blur-3xl"></div>
    </div>

    <div class="relative {{ $isHero ? 'pt-12 sm:pt-14' : 'pt-10' }}">
        <div
            class="portavia-hi absolute left-0 top-0 z-30 inline-flex items-center gap-2 rounded-full border border-line bg-paper/95 px-4 py-2 text-sm font-bold text-ink shadow-lg backdrop-blur-sm sm:left-1"
        >
            <span class="text-lg leading-none" aria-hidden="true">👋</span>
            <span class="font-display tracking-tight">{{ config('module.common.hi') }}</span>
        </div>

        <div class="portavia-float relative mx-auto w-full max-w-[min(100%,20rem)] sm:max-w-[22rem]">
            <div class="portavia-ring pointer-events-none absolute -inset-[10px] -z-10 rounded-[2.35rem] border border-meridian/20" aria-hidden="true"></div>

            <div class="overflow-visible rounded-[2rem] border border-white/50 bg-paper shadow-2xl ring-1 ring-ink/[0.06]">
                <div class="relative aspect-[4/5] w-full overflow-hidden rounded-t-[2rem] bg-paper-dark/[0.04]">
                    <div
                        class="portavia-layer portavia-layer--back pointer-events-none absolute inset-0 -z-10 origin-bottom scale-[0.92] overflow-hidden rounded-[1.85rem] border border-line/40 opacity-50"
                        aria-hidden="true"
                    >
                        <img
                            src="{{ $photoUrl }}"
                            alt=""
                            class="h-full w-full object-cover object-top blur-[2px]"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div
                        class="portavia-layer portavia-layer--mid pointer-events-none absolute inset-0 -z-[5] origin-bottom scale-[0.96] overflow-hidden rounded-[1.92rem] border border-line/60 opacity-70"
                        aria-hidden="true"
                    >
                        <img
                            src="{{ $photoUrl }}"
                            alt=""
                            class="h-full w-full object-cover object-top"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div class="relative z-10 h-full">
                        <img
                            src="{{ $photoUrl }}"
                            alt="{{ $profile->name }}"
                            class="h-full w-full object-cover object-top"
                            loading="{{ $isHero ? 'eager' : 'lazy' }}"
                            decoding="async"
                            @if ($isHero) fetchpriority="high" @endif
                        >
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/15 via-transparent to-transparent"
                            aria-hidden="true"
                        ></div>
                    </div>
                </div>
                <div class="border-t border-line/80 bg-paper/95 px-5 py-4 backdrop-blur-sm">
                    <p class="font-display text-sm font-bold text-ink">{{ config('module.common.tagline') }}</p>
                    <p class="text-xs text-ink-muted">{{ config('module.common.sub_title') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
