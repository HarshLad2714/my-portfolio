<footer class="relative z-10 border-t border-line bg-paper-dark text-paper/90">
    <div class="mx-auto flex max-w-6xl flex-col gap-10 px-4 py-12 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:gap-8">
        <div>
            <p class="font-display text-lg font-bold text-paper">{{ $profile->name }}</p>
            <p class="mt-1 text-sm text-paper/70">{{ $profile->title }}</p>
        </div>
        <div class="text-sm text-paper/70 lg:text-right">
            <p>{{ $profile->email }}</p>
            @if ($profile->phone)
                <p class="mt-1">{{ $profile->phone }}</p>
            @endif
        </div>
        <div class="flex flex-col gap-3 sm:items-end">
            <p class="text-xs font-bold uppercase tracking-widest text-paper/50">{{ config('module.common.connect') }}</p>
            @include('partials.social-links')
        </div>
    </div>
</footer>
