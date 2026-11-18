@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $actions = collect(data_get($section, 'actions', []))
        ->filter(fn (mixed $action): bool => filled(data_get($action, 'label')))
        ->values();

    if ($actions->isEmpty()) {
        $actions = collect([
            [
                'label' => data_get($section, 'label'),
                'url' => data_get($section, 'url'),
                'style' => 'primary',
            ],
        ]);
    }

    $actions = $actions
        ->map(fn (mixed $action): array => [
            'label' => data_get($action, 'label'),
            'url' => PublicUrlSanitizer::sanitize(data_get($action, 'url', data_get($action, 'href'))),
            'style' => data_get($action, 'style'),
        ])
        ->filter(fn (array $action): bool => filled($action['label']) && filled($action['url']))
        ->values();
    $hasContent = filled($eyebrow) || filled($heading) || filled($summary) || $actions->isNotEmpty();
@endphp

@if ($hasContent)
    <section
        id="cta"
        class="eser-section eser-cta"
    >
        <div class="eser-section-inner">
            @if (filled($eyebrow))
                <p class="eser-eyebrow">{{ $eyebrow }}</p>
            @endif
            @if (filled($heading))
                <h2>{{ $heading }}</h2>
                <hr class="eser-heading-rule eser-heading-rule-accent" />
            @endif
            @if (filled($summary))
                <p class="eser-summary">{{ $summary }}</p>
            @endif

            @if ($actions->isNotEmpty())
                <div class="eser-actions">
                    @foreach ($actions as $action)
                        <a
                            class="eser-button {{ $action['style'] === 'secondary' ? 'eser-button-quiet' : '' }}"
                            href="{{ $action['url'] }}"
                        >
                            {{ $action['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
