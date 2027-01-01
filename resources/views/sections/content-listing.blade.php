@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\ThemeBlog\Support\Byline;

    $items = collect(data_get($section, 'items', data_get($section, 'posts', [])));
    // As many to a row as leaves nobody alone on the last one.
    $columns = collect([3, 2])->first(fn (int $columns): bool => $items->count() % $columns !== 1, 3);
    $isGrid = ($variant ?? data_get($section, 'variant')) === 'grid';
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

{{-- Dated stories one under another. The grid variant sets a few side by side, for further reading. --}}
@if ($hasContent)
    <section
        id="content-listing"
        class="eser-section eser-section-ruled"
    >
        <div class="eser-section-inner">
            @include('capell-theme-blog::sections.partials.head')

            @if ($items->isNotEmpty())
                <div
                    class="{{ $isGrid ? 'eser-reads' : 'eser-listing' }}"
                    data-columns="{{ min($columns, $items->count()) }}"
                >
                    @foreach ($items as $item)
                        <article class="eser-read">
                            @if (filled(PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))))
                                <x-capell-block-library::picture-link
                                    :url="PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')))"
                                >
                                    <x-capell::image-source
                                        :image="PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))"
                                        alt="{{ data_get($item, 'imageAlt', '') }}"
                                        width="900"
                                        height="600"
                                        loading="lazy"
                                        decoding="async"
                                        class="eser-read-picture"
                                    />
                                </x-capell-block-library::picture-link>
                            @endif

                            <div>
                                <h3 class="eser-story-title">
                                    @include('capell-theme-blog::sections.partials.story-title')
                                </h3>
                                @if (filled(data_get($item, 'summary', data_get($item, 'description'))))
                                    <p class="eser-story-summary">{{ data_get($item, 'summary', data_get($item, 'description')) }}</p>
                                @endif
                                @include('capell-theme-blog::sections.partials.byline', ['byline' => Byline::from($item)])
                            </div>
                        </article>
                        @if (filled(data_get($item, 'publishedAt', data_get($item, 'datePublished'))))
                            <x-capell-theme-foundation::structured-data
                                :schema="Byline::schema($item)"
                            />
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
