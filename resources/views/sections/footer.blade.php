@if (filled(data_get($section, 'brandName', data_get($section, 'brand'))) || filled(data_get($section, 'summary')) || filled(data_get($section, 'note')) || collect(data_get($section, 'columns', []))->contains(fn (mixed $column): bool => filled(data_get($column, 'heading', data_get($column, 'title'))) || collect(data_get($column, 'links', []))->contains(fn (mixed $link): bool => filled(data_get($link, 'label')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($link, 'url'))))))
    <footer class="eser-footer">
        <div class="eser-footer-inner">
            @if (filled(data_get($section, 'brandName', data_get($section, 'brand'))) || filled(data_get($section, 'summary')) || filled(data_get($section, 'note')))
                <div class="eser-footer-publication">
                    @if (filled(data_get($section, 'brandName', data_get($section, 'brand'))))
                        <a
                            class="eser-footer-wordmark"
                            href="{{ \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/')) ?? '/' }}"
                        >
                            {{ data_get($section, 'brandName', data_get($section, 'brand')) }}
                        </a>
                    @endif

                    @if (filled(data_get($section, 'summary')))
                        <p class="eser-footer-summary">{{ data_get($section, 'summary') }}</p>
                    @endif

                    @if (filled(data_get($section, 'note')))
                        <p class="eser-footer-note">{{ data_get($section, 'note') }}</p>
                    @endif
                </div>
            @endif

            @foreach (data_get($section, 'columns', []) as $column)
                @if (filled(data_get($column, 'heading', data_get($column, 'title'))) || collect(data_get($column, 'links', []))->contains(fn (mixed $link): bool => filled(data_get($link, 'label')) && filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($link, 'url')))))
                    <div class="eser-footer-column">
                        @if (filled(data_get($column, 'heading', data_get($column, 'title'))))
                            <h2>
                                {{ data_get($column, 'heading', data_get($column, 'title')) }}
                            </h2>
                        @endif
                        <ul>
                            @foreach (data_get($column, 'links', []) as $link)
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
                    </div>
                @endif
            @endforeach
        </div>

        <x-capell::layout.area area="footer" />
    </footer>
@endif
