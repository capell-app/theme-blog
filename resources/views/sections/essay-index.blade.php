@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\ThemeBlog\Support\Byline;

    $items = collect(data_get($section, 'items', data_get($section, 'essays', [])))->values();
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

{{--
    Three columns of falling size: the first story with its picture, the second in large words, then a short list.
    More than five stories run on underneath, three to a row.
--}}
@if ($hasContent)
    <section
        id="essay-index"
        class="eser-section eser-section-ruled"
    >
        <div class="eser-section-inner">
            @include('capell-theme-blog::sections.partials.head')

            @if ($items->isNotEmpty())
                <div
                    class="eser-stories"
                    data-count="{{ min($items->count(), 3) }}"
                >
                    @foreach ([$items->take(1), $items->slice(1, 1), $items->slice(2, 3), $items->slice(5)] as $column)
                        @if ($column->isNotEmpty())
                            <div
                                @class([
                                    'eser-stories-first' => $loop->index === 0,
                                    'eser-stories-large' => $loop->index === 1,
                                    'eser-stories-list' => $loop->index === 2,
                                    'eser-stories-more' => $loop->index === 3,
                                ])
                            >
                                @foreach ($column as $item)
                                    <article class="eser-story">
                                        @if (filled(PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))))
                                            <x-capell-block-library::picture-link
                                                :url="PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')))"
                                            >
                                                <x-capell::image-source
                                                    :image="PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))"
                                                    alt="{{ data_get($item, 'imageAlt', '') }}"
                                                    width="1200"
                                                    height="800"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="eser-story-picture"
                                                />
                                            </x-capell-block-library::picture-link>
                                        @endif

                                        <h3 class="eser-story-title">
                                            @include('capell-theme-blog::sections.partials.story-title')
                                        </h3>
                                        @if (filled(data_get($item, 'summary', data_get($item, 'dek'))))
                                            <p class="eser-story-summary">{{ data_get($item, 'summary', data_get($item, 'dek')) }}</p>
                                        @endif
                                        @include('capell-theme-blog::sections.partials.byline', ['byline' => Byline::from($item)])
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
