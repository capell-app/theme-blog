@php
    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $items = collect(data_get($section, 'items', []));
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $hasContent = filled($heading) || filled($summary) || $items->isNotEmpty();
@endphp

@if ($hasContent)
    <section
        id="proof"
        class="eser-section eser-section-shade"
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

            @if ($items->isNotEmpty())
                <div class="eser-list">
                    @foreach ($items as $item)
                        <article class="eser-list-item">
                            <h3 class="eser-list-title">
                                {{ data_get($item, 'title', data_get($item, 'value', '')) }}
                            </h3>
                            <p class="eser-list-body">{{ data_get($item, 'summary', data_get($item, 'label', '')) }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
