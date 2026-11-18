@php
    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $terms = collect(data_get($section, 'terms', []));
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $hasContent = filled($heading) || filled($summary) || $terms->isNotEmpty();
@endphp

{{--
    contextual-glossary-hover, compact variant — same hover/long-press
    mechanic as the default treatment (see contextual-glossary.blade.php),
    rendered as a dense two-column term strip rather than a run-in
    paragraph plus full definition list, for a shorter aside placement.
--}}
@if ($hasContent)
    <section
        id="contextual-glossary"
        class="eser-section eser-section-compact"
    >
        <div class="eser-section-inner">
            @if (filled($eyebrow))
                <p class="eser-eyebrow">{{ $eyebrow }}</p>
            @endif
            @if (filled($heading))
                <h2>{{ $heading }}</h2>
                <hr class="eser-heading-rule" />
            @endif
            @if (filled($summary))
                <p class="eser-summary">{{ $summary }}</p>
            @endif

            @if ($terms->isNotEmpty())
                <div class="eser-glossary-strip">
                    @foreach ($terms as $term)
                        @php
                        $termLabel = data_get($term, 'term', '');
                        $definition = data_get($term, 'definition', '');
                    @endphp
                        <dfn
                            class="eser-glossary-term eser-glossary-term-strip"
                            tabindex="0"
                            title="{{ $definition }}"
                            data-definition="{{ $definition }}"
                            >{{ $termLabel }}</dfn
                        >
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
