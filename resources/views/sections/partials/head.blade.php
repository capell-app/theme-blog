{{-- The words that open a section. --}}
@if (filled(data_get($section, 'eyebrow', data_get($section, 'kicker'))))
    <p class="eser-eyebrow">
        {{ data_get($section, 'eyebrow', data_get($section, 'kicker')) }}
    </p>
@endif
@if (filled(data_get($section, 'heading')))
    <h2>{{ data_get($section, 'heading') }}</h2>
@endif
@if (filled(data_get($section, 'summary')))
    <p class="eser-summary">{{ data_get($section, 'summary') }}</p>
@endif
