@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $homeUrl = PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/theme-blog')) ?? '/theme-blog';
@endphp

<footer class="eser-footer">
    <div class="eser-footer-inner">
        <div class="eser-footer-publication">
            <a
                class="eser-footer-wordmark"
                href="{{ $homeUrl }}"
            >
                {{ data_get($section, 'brandName', __('capell-theme-blog::sections.navigation.brand')) }}
            </a>

            @if (filled(data_get($section, 'summary')))
                <p class="eser-footer-summary">{{ data_get($section, 'summary') }}</p>
            @endif

            <p class="eser-footer-note">{{ __('capell-theme-blog::sections.footer.note') }}</p>
        </div>

        @foreach (data_get($section, 'columns', []) as $column)
            <div class="eser-footer-column">
                <h2>
                    {{ data_get($column, 'heading', data_get($column, 'title', '')) }}
                </h2>
                <ul>
                    @foreach (data_get($column, 'links', []) as $link)
                        @php
                            $safeFooterLinkUrl = PublicUrlSanitizer::sanitize(data_get($link, 'url'));
                        @endphp

                        @if (filled(data_get($link, 'label')) && filled($safeFooterLinkUrl))
                            <li>
                                <a href="{{ $safeFooterLinkUrl }}">
                                    {{ data_get($link, 'label') }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <x-capell::layout.area area="footer" />
</footer>
