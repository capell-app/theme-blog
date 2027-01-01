@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\ThemeBlog\Support\Byline;

    $items = collect(data_get($section, 'items', data_get($section, 'authors', [])));
    $showsWorks = ($variant ?? null) === 'bibliography';
    // As many to a row as leaves nobody alone on the last one.
    $columns = collect([4, 3, 2])->first(fn (int $columns): bool => $items->count() % $columns !== 1, 3);
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

{{-- Writers side by side, or one writer as a note. The bibliography variant lists earlier work under each. --}}
@if ($hasContent)
    <section
        id="author-profiles"
        @class(['eser-section eser-section-ruled', 'eser-author-note' => $items->count() === 1])
    >
        <div class="eser-section-inner">
            @include('capell-theme-blog::sections.partials.head')

            @if ($items->isNotEmpty())
                <div
                    class="eser-writers"
                    data-columns="{{ min($columns, $items->count()) }}"
                >
                    @foreach ($items as $item)
                        <article class="eser-writer">
                            @if (filled(PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))))
                                <x-capell-block-library::picture-link
                                    :url="PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')))"
                                    class="w-fit"
                                >
                                    <x-capell::image-source
                                        :image="PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))"
                                        alt="{{ data_get($item, 'imageAlt', '') }}"
                                        width="104"
                                        height="104"
                                        loading="lazy"
                                        decoding="async"
                                        class="eser-portrait"
                                    />
                                </x-capell-block-library::picture-link>
                            @elseif (Byline::initials((string) data_get($item, 'title', data_get($item, 'name', ''))) !== '')
                                <span
                                    class="eser-portrait eser-initials"
                                    aria-hidden="true"
                                    >{{ Byline::initials((string) data_get($item, 'title', data_get($item, 'name', ''))) }}</span
                                >
                            @endif

                            <div>
                                <h3 class="eser-writer-name">
                                    @include('capell-theme-blog::sections.partials.story-title')
                                </h3>
                                <p class="eser-writer-text">{{ data_get($item, 'summary', data_get($item, 'bio', '')) }}</p>

                                @if ($showsWorks && collect(data_get($item, 'bibliography', []))->isNotEmpty())
                                    <ul class="eser-bibliography">
                                        @foreach (data_get($item, 'bibliography', []) as $work)
                                            <li class="eser-bibliography-item">
                                                <span
                                                    class="eser-bibliography-title"
                                                >
                                                    @include('capell-theme-blog::sections.partials.story-title', ['item' => $work])
                                                </span>
                                                @if (filled(data_get($work, 'year')))
                                                    <span
                                                        class="eser-bibliography-year"
                                                        >{{ data_get($work, 'year') }}</span
                                                    >
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
