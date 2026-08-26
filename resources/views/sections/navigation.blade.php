@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $homeUrl = PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/theme-blog')) ?? '/theme-blog';
    $ctaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl'));
@endphp

<header class="eser-masthead">
    <div class="eser-masthead-inner">
        <a
            class="eser-masthead-brand"
            href="{{ $homeUrl }}"
        >
            <span class="eser-masthead-wordmark">
                {{ data_get($section, 'brandName', __('capell-theme-blog::sections.navigation.brand')) }}
            </span>
            <span class="eser-masthead-edition">
                {{ __('capell-theme-blog::sections.navigation.edition') }}
            </span>
        </a>

        @if (filled(data_get($section, 'items')))
            <nav
                aria-label="{{ __('capell-theme-blog::sections.navigation.aria_label') }}"
            >
                <ul class="eser-masthead-links">
                    @foreach (data_get($section, 'items', []) as $link)
                        @php
                            $safeLinkUrl = PublicUrlSanitizer::sanitize(data_get($link, 'url'));
                        @endphp

                        @if (filled(data_get($link, 'label')) && filled($safeLinkUrl))
                            <li>
                                <a href="{{ $safeLinkUrl }}">
                                    {{ data_get($link, 'label') }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>
        @endif

        @if (filled(data_get($section, 'ctaLabel')) && filled($ctaUrl))
            <a
                class="eser-masthead-cta"
                href="{{ $ctaUrl }}"
            >
                {{ data_get($section, 'ctaLabel') }}
            </a>
        @endif
    </div>
</header>
