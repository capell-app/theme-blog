@php
    $items = collect(data_get($section, 'items', []));
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

@if ($hasContent)
    <section
        id="proof"
        class="eser-section eser-section-tint"
    >
        <div class="eser-section-inner eser-topics">
            <div>
                @include('capell-theme-blog::sections.partials.head')
            </div>

            @if ($items->isNotEmpty())
                <div class="eser-list">
                    @foreach ($items as $item)
                        <article class="eser-list-item">
                            <h3 class="eser-story-title">
                                {{ data_get($item, 'title', data_get($item, 'value', '')) }}
                            </h3>
                            <p class="eser-topic-text">{{ data_get($item, 'summary', data_get($item, 'label', '')) }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
