@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $brand = data_get($section, 'brandName', data_get($section, 'brand'));
    $path = $pageStory->path ?? '';
    $links = collect(data_get($section, 'items', []))
        ->map(fn (mixed $link): array => ['label' => data_get($link, 'label'), 'url' => PublicUrlSanitizer::sanitize(data_get($link, 'url'))])
        ->filter(fn (array $link): bool => filled($link['label']) && filled($link['url']))
        ->map(fn (array $link): array => [...$link, 'current' => $path !== '' && $link['url'] === $path])
        ->values();
    $ctaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl'));
    $hasCta = filled(data_get($section, 'ctaLabel')) && filled($ctaUrl);
@endphp

@if (filled($brand) || $links->isNotEmpty() || $hasCta)
    <header class="eser-masthead">
        <div
            class="eser-masthead-inner"
            data-header-row
        >
            @if (filled($brand))
                <a
                    class="eser-masthead-brand"
                    href="{{ PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/')) ?? '/' }}"
                >
                    <span class="eser-masthead-wordmark">{{ $brand }}</span>
                    @if (filled(data_get($section, 'edition')))
                        <span
                            class="eser-masthead-edition"
                            >{{ data_get($section, 'edition') }}</span
                        >
                    @endif
                </a>
            @endif

            @if ($links->isNotEmpty())
                <nav
                    class="eser-masthead-nav"
                    aria-label="{{ __('capell-theme-blog::sections.navigation.aria_label') }}"
                >
                    <ul class="eser-masthead-links">
                        @foreach ($links as $link)
                            <li>
                                <a
                                    href="{{ $link['url'] }}"
                                    @if ($link['current']) aria-current="page" @endif
                                    >{{ $link['label'] }}</a
                                >
                            </li>
                        @endforeach
                    </ul>
                </nav>
                {{-- The same links on a narrow screen, opened by a button that works without a script. --}}
                <details class="eser-masthead-menu">
                    <summary>
                        {{ __('capell-theme-blog::sections.navigation.menu') }}
                    </summary>
                    <nav
                        aria-label="{{ __('capell-theme-blog::sections.navigation.aria_label') }}"
                        data-header-menu
                    >
                        <ul>
                            @foreach ($links as $link)
                                <li>
                                    <a
                                        href="{{ $link['url'] }}"
                                        @if ($link['current']) aria-current="page" @endif
                                        >{{ $link['label'] }}</a
                                    >
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </details>
            @endif

            @if ($hasCta)
                <a
                    class="eser-masthead-cta"
                    data-header-part
                    href="{{ $ctaUrl }}"
                    >{{ data_get($section, 'ctaLabel') }}</a
                >
            @endif
        </div>
    </header>

    @include('capell-theme-foundation::theme.partials.header-fit')
@endif
