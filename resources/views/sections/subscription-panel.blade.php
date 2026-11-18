@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $items = collect(data_get($section, 'items', data_get($section, 'plans', [])));
    $formAction = PublicUrlSanitizer::sanitize(data_get($section, 'action'));
    $hasContent = filled($heading) || filled($summary) || $items->isNotEmpty();
@endphp

@if ($hasContent)
    <section
        id="subscription-panel"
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
                <div class="eser-subscription-grid">
                    @foreach ($items as $item)
                        <div class="eser-plan">
                            <h3 class="eser-plan-title">
                                {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                            </h3>
                            <p class="eser-plan-body">
                                {{ data_get($item, 'summary', data_get($item, 'description', '')) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif

            <x-capell::newsletter-form
                :fallback-action="(string) ($formAction ?? '')"
                source="blog_subscription"
                class="eser-form"
            >
                <div class="eser-field">
                    <label
                        class="eser-label"
                        for="eser-subscribe-email"
                    >
                        {{ __('capell-theme-blog::sections.subscription_panel.email_label') }}
                    </label>
                    <input
                        id="eser-subscribe-email"
                        class="eser-input"
                        type="email"
                        name="email"
                        autocomplete="email"
                        placeholder="{{ __('capell-theme-blog::sections.subscription_panel.email_placeholder') }}"
                        @if (filled(data_get($section, 'formNote'))) aria-describedby="eser-subscribe-privacy" @endif
                        required
                    />
                </div>
                <button
                    type="submit"
                    class="eser-button"
                >
                    {{ __('capell-theme-blog::sections.subscription_panel.button') }}
                </button>
                @if (filled(data_get($section, 'formNote')))
                    <p
                        id="eser-subscribe-privacy"
                        class="eser-form-note"
                    >
                        {{ data_get($section, 'formNote') }}
                    </p>
                @endif
            </x-capell::newsletter-form>
        </div>
    </section>
@endif
