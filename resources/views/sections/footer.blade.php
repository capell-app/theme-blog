@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\FoundationTheme\Support\BreakableAddress;

    $links = fn (mixed $links): \Illuminate\Support\Collection => collect(is_iterable($links) ? $links : [])
        ->map(fn (mixed $link): array => ['label' => data_get($link, 'label'), 'url' => PublicUrlSanitizer::sanitize(data_get($link, 'url'))])
        ->filter(fn (array $link): bool => filled($link['label']) && filled($link['url']))
        ->values();
    $brand = data_get($section, 'brandName', data_get($section, 'brand'));
    $columns = collect(data_get($section, 'columns', []))
        ->map(fn (mixed $column): array => ['heading' => data_get($column, 'heading', data_get($column, 'title')), 'links' => $links(data_get($column, 'links'))])
        ->filter(fn (array $column): bool => filled($column['heading']) || $column['links']->isNotEmpty())
        ->values();
    $legalLinks = $links(data_get($section, 'legalLinks'));
    $hasPublication = filled($brand) || filled(data_get($section, 'summary')) || filled(data_get($section, 'note'));
    $hasLegal = filled(data_get($section, 'legal')) || $legalLinks->isNotEmpty();
@endphp

@if ($hasPublication || $columns->isNotEmpty() || $hasLegal)
    <footer class="eser-footer eser-band">
        <div class="eser-footer-inner">
            @if ($hasPublication)
                <div class="eser-footer-publication">
                    @if (filled($brand))
                        <a
                            class="eser-footer-wordmark"
                            href="{{ PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/')) ?? '/' }}"
                            >{{ $brand }}</a
                        >
                    @endif
                    @if (filled(data_get($section, 'summary')))
                        <p>{{ data_get($section, 'summary') }}</p>
                    @endif
                    @if (filled(data_get($section, 'note')))
                        <p class="eser-footer-note">{{ data_get($section, 'note') }}</p>
                    @endif
                </div>
            @endif

            @foreach ($columns as $column)
                <div class="eser-footer-column">
                    @if (filled($column['heading']))
                        <h2>{{ $column['heading'] }}</h2>
                    @endif
                    <ul>
                        @foreach ($column['links'] as $link)
                            <li>
                                <a href="{{ $link['url'] }}">
                                    <span
                                        >{{ BreakableAddress::html($link['label']) }}</span
                                    >
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            @if ($hasLegal)
                <div
                    class="eser-footer-legal"
                    data-privacy-consent-place
                >
                    @if (filled(data_get($section, 'legal')))
                        <p>{{ data_get($section, 'legal') }}</p>
                    @endif
                    @foreach ($legalLinks as $link)
                        <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            @endif
        </div>

        <x-capell::layout.area area="footer" />
    </footer>
@endif
