@props(['innovation', 'headingTag' => 'h3'])

<a href="{{ route('catalog.show', $innovation->slug) }}" class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full hover:border-light-secondary hover:shadow-md transition-all duration-state-change ease-state-change min-w-0">
    <img src="{{ $innovation->image_url }}" alt="{{ $innovation->title }}" loading="lazy" class="w-full h-40 md:h-44 object-cover bg-light-surface-container">
    <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm flex-1 min-w-0">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-md text-light-secondary">{{ $innovation->ip_type }}</span>
            <x-status-badge :status="$innovation->status" />
        </div>
        <{{ $headingTag }} class="font-headline text-headline-sm text-light-on-surface group-hover:text-light-secondary transition-colors text-balance break-words">
            {{ $innovation->title }}
        </{{ $headingTag }}>
        <p class="font-body text-body-md text-light-on-surface-variant break-words">
            {{ $innovation->inventor }}
        </p>
        <div class="pt-gutter-sm mt-auto border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm text-light-on-surface-variant">
            <span class="font-mono text-mono-md tabular-nums break-all">{{ $innovation->registration_number ?? '—' }}</span>
            <span class="font-body text-body-md shrink-0 tabular-nums">{{ $innovation->formattedSubmissionDate() }}</span>
        </div>
    </div>
</a>
