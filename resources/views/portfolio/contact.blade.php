@extends('layouts.portfolio')

@section('title', 'Contact')

@section('content')
    <div id="contact-page" class="contact-page">
        <header class="contact-hero relative overflow-hidden border-b border-line">
            <div class="about-hero__mesh pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute left-1/2 top-0 h-[1px] w-[min(100%,48rem)] -translate-x-1/2 bg-gradient-to-r from-transparent via-meridian/40 to-transparent" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-12 pt-14 sm:px-6 sm:pb-16 sm:pt-20">
                <p class="about-reveal font-display text-sm font-bold uppercase tracking-[0.25em] text-meridian" data-reveal>{{ config('module.contact_us.contact') }}</p>
                <h1 class="about-reveal about-reveal--d1 font-display mt-5 max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl" data-reveal>
                    <span class="about-hero__gradient">{{ config('module.contact_us.contact_heading_title') }}</span>
                </h1>
                <p class="about-reveal about-reveal--d2 mt-8 max-w-2xl text-lg leading-relaxed text-ink-muted sm:text-xl" data-reveal>
                    {{ config('module.contact_us.contact_heading_sub_title') }}
                </p>
            </div>
        </header>

        <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
            <div class="pointer-events-none absolute left-1/4 top-1/3 h-96 w-96 -translate-x-1/2 rounded-full bg-peach/40 blur-3xl" aria-hidden="true"></div>

            <div class="relative grid gap-12 lg:grid-cols-2 lg:gap-20">
                <div class="space-y-8">
                    <div class="about-reveal space-y-6" data-reveal>
                        <p class="font-mono text-xs font-bold uppercase tracking-[0.2em] text-ink-muted">{{ config('module.contact_us.direct_title') }}</p>
                        <div class="contact-info-card group relative overflow-hidden rounded-2xl border border-line/90 bg-gradient-to-br from-paper to-ink/[0.02] p-6 shadow-md ring-1 ring-ink/[0.04] transition duration-500 hover:-translate-y-1 hover:border-meridian/25 hover:shadow-xl">
                            <div class="contact-info-card__shine pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500 group-hover:opacity-100" aria-hidden="true"></div>
                            <div class="relative space-y-5">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-ink-muted">{{ config('module.common.address') }}</p>
                                    <p class="mt-2 leading-relaxed text-ink">{{ $profile->address }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-ink-muted">{{ config('module.common.email') }}</p>
                                    <a class="mt-2 inline-block font-medium text-meridian transition hover:underline" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                                </div>
                                @if ($profile->phone)
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-ink-muted">{{ config('module.common.phone') }}</p>
                                        <a class="mt-2 inline-block font-medium text-ink transition hover:text-meridian" href="tel:{{ preg_replace('/\D+/', '', $profile->phone) }}">{{ $profile->phone }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="about-reveal rounded-2xl border border-dashed border-meridian/25 bg-meridian/[0.04] px-6 py-5 text-sm leading-relaxed text-ink-muted" data-reveal>
                        <span class="font-display font-bold text-ink">{{ config('module.contact_us.tip_title') }}</span>
                        {{ config('module.contact_us.tip_content') }}
                    </div>
                </div>

                <div class="about-reveal" data-reveal>
                    <div class="contact-form-shell group relative overflow-hidden rounded-3xl border border-line/90 bg-gradient-to-br from-paper via-paper to-ink/[0.02] p-8 shadow-xl ring-1 ring-ink/[0.06] sm:p-10">
                        <div class="contact-form-shell__glow pointer-events-none absolute -inset-px rounded-[1.35rem] bg-gradient-to-br from-meridian/15 via-transparent to-peach/20 opacity-50 blur-xl transition duration-700 group-hover:opacity-80" aria-hidden="true"></div>
                        <div class="relative">
                            @if (session('status'))
                                <div class="mb-8 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-ink">
                                    {{ session('status') }}
                                </div>
                            @endif

                            <form method="post" action="{{ route('contact.store') }}" class="contact-form space-y-6">
                                @csrf
                                <div class="contact-field">
                                    <label for="name" class="contact-label">{{ config('module.contact_us.name_title') }}</label>
                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name') }}"
                                        required
                                        autocomplete="name"
                                        class="contact-input"
                                    >
                                    @error('name')
                                        <p class="mt-1.5 text-sm text-meridian">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="contact-field">
                                    <label for="email" class="contact-label">{{ config('module.common.email') }}</label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        class="contact-input"
                                    >
                                    @error('email')
                                        <p class="mt-1.5 text-sm text-meridian">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="contact-field">
                                    <label for="subject" class="contact-label">{{ config('module.contact_us.subject_title') }} <span class="font-normal text-ink-muted">(optional)</span></label>
                                    <input
                                        id="subject"
                                        name="subject"
                                        type="text"
                                        value="{{ old('subject') }}"
                                        class="contact-input"
                                    >
                                    @error('subject')
                                        <p class="mt-1.5 text-sm text-meridian">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="contact-field">
                                    <label for="message" class="contact-label">{{ config('module.contact_us.message_title') }}</label>
                                    <textarea
                                        id="message"
                                        name="message"
                                        rows="5"
                                        required
                                        class="contact-textarea"
                                    >{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1.5 text-sm text-meridian">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button
                                    type="submit"
                                    data-magnetic
                                    class="contact-submit group relative w-full overflow-hidden rounded-full bg-meridian py-4 text-sm font-bold text-paper shadow-lg shadow-meridian/30 ring-1 ring-white/10 transition hover:bg-meridian-dim"
                                >
                                    <span class="magnetic__inner relative z-10 inline-block">{{ config('module.contact_us.send_message_btn') }}</span>
                                    <span class="pointer-events-none absolute inset-0 translate-y-full bg-white/15 transition duration-300 group-hover:translate-y-0" aria-hidden="true"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
