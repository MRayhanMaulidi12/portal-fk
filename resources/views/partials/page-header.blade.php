{{-- Partial header halaman publik: butuh variabel $breadcrumbs (array label => url|null), $title, $subtitle opsional --}}
<section class="bg-light-surface-container-low border-b border-light-outline-variant px-gutter-md lg:px-page-margin py-gutter-xl">
    <div class="max-w-[1240px] mx-auto flex flex-col gap-gutter-sm">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
            @foreach ($breadcrumbs as $label => $url)
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-light-primary">{{ $label }}</a>
                @else
                    <span class="text-light-primary">{{ $label }}</span>
                @endif
                @if (! $loop->last)
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
                @endif
            @endforeach
        </nav>
        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $title }}</h1>
        @if (! empty($subtitle))
            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-prose text-pretty">{{ $subtitle }}</p>
        @endif
    </div>
</section>
