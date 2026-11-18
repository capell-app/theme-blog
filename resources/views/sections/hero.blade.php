@php
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $heading = data_get($section, 'heading', data_get($section, 'title'));
    $summary = data_get($section, 'summary', data_get($section, 'description'));
    $actions = collect(data_get($section, 'actions', []))
        ->filter(fn (mixed $action): bool => filled(data_get($action, 'label')))
        ->values();

    if ($actions->isEmpty()) {
        $actions = collect([
            [
                'label' => data_get($section, 'primary_label'),
                'url' => data_get($section, 'primary_url', data_get($section, 'primary.href')),
                'style' => 'primary',
            ],
            [
                'label' => data_get($section, 'secondary_label'),
                'url' => data_get($section, 'secondary_url', data_get($section, 'secondary.href')),
                'style' => 'secondary',
            ],
        ]);
    }

    $actions = $actions
        ->map(fn (mixed $action): array => [
            'label' => data_get($action, 'label'),
            'url' => \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($action, 'url', data_get($action, 'href'))),
            'style' => data_get($action, 'style'),
        ])
        ->filter(fn (array $action): bool => filled($action['label']) && filled($action['url']))
        ->values();

    $mediaUrl = \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($section, 'mediaUrl', data_get($section, 'media_url')));
    $mediaAlt = data_get($section, 'mediaAlt', data_get($section, 'media_alt'));
    $hasContent = filled($eyebrow) || filled($heading) || filled($summary) || $actions->isNotEmpty() || filled($mediaUrl);
@endphp

@if ($hasContent)
    <section class="eser-section eser-hero">
        <div class="eser-section-inner">
            @if (filled($eyebrow))
                <p class="eser-eyebrow">{{ $eyebrow }}</p>
            @endif
            @if (filled($heading))
                <{{ $headingLevel ?? 'h1' }}
                    >{{ $heading }}</{{ $headingLevel ?? 'h1' }}
                >
                <hr class="eser-heading-rule eser-heading-rule-accent" />
            @endif
            @if (filled($summary))
                <p class="eser-summary">{{ $summary }}</p>
            @endif

            @if ($actions->isNotEmpty())
                <div class="eser-actions">
                    @foreach ($actions as $action)
                        <a
                            class="eser-button {{ data_get($action, 'style') === 'secondary' ? 'eser-button-quiet' : '' }}"
                            href="{{ $action['url'] }}"
                        >
                            {{ $action['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if (filled($mediaUrl))
                <figure class="eser-hero-figure">
                    <x-capell::image-source
                        :image="$mediaUrl"
                        alt="{{ $mediaAlt ?? $heading ?? '' }}"
                        width="1600"
                        height="900"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                        class="eser-hero-media"
                    />
                    @if (filled($mediaAlt))
                        <figcaption class="eser-hero-caption">
                            {{ $mediaAlt }}
                        </figcaption>
                    @endif
                </figure>
            @endif
        </div>
    </section>
@endif
