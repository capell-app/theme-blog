@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $items = collect(data_get($section, 'items', []));
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

@if ($hasContent)
    <section
        id="features"
        class="eser-section"
    >
        <div class="eser-section-inner eser-topics">
            <div>
                @include('capell-theme-blog::sections.partials.head')
            </div>

            @if ($items->isNotEmpty())
                <ul class="eser-topic-list">
                    @foreach ($items as $item)
                        <li>
                            @if (filled(PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))))
                                <x-capell-block-library::picture-link
                                    :url="PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')))"
                                >
                                    <x-capell::image-source
                                        :image="PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')))"
                                        alt="{{ data_get($item, 'imageAlt', '') }}"
                                        width="800"
                                        height="600"
                                        loading="lazy"
                                        decoding="async"
                                        class="eser-feature-media"
                                    />
                                </x-capell-block-library::picture-link>
                            @endif

                            <h3 class="eser-topic-title">
                                @include('capell-theme-blog::sections.partials.story-title')
                            </h3>
                            @if (filled(data_get($item, 'summary', data_get($item, 'description'))))
                                <p class="eser-topic-text">{{ data_get($item, 'summary', data_get($item, 'description')) }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endif
