@if (filled(data_get($section, 'brandName', data_get($section, 'brand'))) || collect(data_get($section, 'items', []))->contains(fn (mixed $link): bool => filled(data_get($link, 'label')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($link, 'url')))) || (filled(data_get($section, 'ctaLabel')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl')))))
    <header class="eser-masthead">
        <div class="eser-masthead-inner">
            @if (filled(data_get($section, 'brandName', data_get($section, 'brand'))))
                <a
                    class="eser-masthead-brand"
                    href="{{ \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/')) ?? '/' }}"
                >
                    <span class="eser-masthead-wordmark">
                        {{ data_get($section, 'brandName', data_get($section, 'brand')) }}
                    </span>
                    @if (filled(data_get($section, 'edition')))
                        <span class="eser-masthead-edition">
                            {{ data_get($section, 'edition') }}
                        </span>
                    @endif
                </a>
            @endif

            @if (collect(data_get($section, 'items', []))->contains(fn (mixed $link): bool => filled(data_get($link, 'label')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($link, 'url')))))
                <nav
                    aria-label="{{ __('capell-theme-blog::sections.navigation.aria_label') }}"
                >
                    <ul class="eser-masthead-links">
                        @foreach (data_get($section, 'items', []) as $link)
                            @if (filled(data_get($link, 'label')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($link, 'url'))))
                                <li>
                                    <a
                                        href="{{ \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($link, 'url')) }}"
                                    >
                                        {{ data_get($link, 'label') }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if (filled(data_get($section, 'ctaLabel')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl'))))
                <a
                    class="eser-masthead-cta"
                    href="{{ \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl')) }}"
                >
                    {{ data_get($section, 'ctaLabel') }}
                </a>
            @endif
        </div>
    </header>
@endif
