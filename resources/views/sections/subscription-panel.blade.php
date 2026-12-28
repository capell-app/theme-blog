@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $items = collect(data_get($section, 'items', data_get($section, 'plans', [])));
    $formAction = PublicUrlSanitizer::sanitize(data_get($section, 'action'));
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

@if ($hasContent)
    <section
        id="subscription-panel"
        class="eser-section eser-section-ruled"
    >
        <div class="eser-section-inner">
            <div class="eser-subscribe">
                <div>
                    @include('capell-theme-blog::sections.partials.head')
                </div>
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

            @if ($items->isNotEmpty())
                <div class="eser-subscription-grid">
                    @foreach ($items as $item)
                        <div class="eser-plan">
                            <h3 class="eser-story-title">
                                {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                            </h3>
                            <p class="eser-topic-text">{{ data_get($item, 'summary', data_get($item, 'description', '')) }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
