@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Illuminate\Support\Str;

    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $items = collect(data_get($section, 'items', data_get($section, 'essays', [])));
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $hasContent = filled($heading) || filled($summary) || $items->isNotEmpty();
@endphp

{{--
    essay-with-dropcap-and-marginalia (Part 2 §B, blog's headline
    mechanic). This variant differs from the base essay-index by giving the
    featured essay a genuine long-form treatment: a dropcap lead paragraph
    (reusing the `.eser-dropcap` prose rule already carried by
    editorial-statement) plus a margin aside carrying the editors' pull
    annotations for that piece — the "marginalia" half of the mechanic.
    Non-featured rows keep the plain numbered-index treatment.
--}}
@if ($hasContent)
    <section
        id="essay-index"
        class="eser-section eser-section-wide"
    >
        <div class="eser-section-inner">
            @if (filled($eyebrow))
                <p class="eser-eyebrow">{{ $eyebrow }}</p>
            @endif
            @if (filled($heading))
                <h2>{{ $heading }}</h2>
            @endif
            @if (filled($summary))
                <p class="eser-summary">{{ $summary }}</p>
            @endif

            @if ($items->isNotEmpty())
                <div class="eser-index">
                    @foreach ($items as $item)
                        @php
                        $itemUrl = PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')));
                        $itemImage = PublicUrlSanitizer::sanitize(data_get($item, 'image', data_get($item, 'imageUrl')));
                        $itemAlt = data_get($item, 'imageAlt', data_get($item, 'title', ''));
                        $author = data_get($item, 'author', data_get($item, 'byline'));
                        $isFeatured = $loop->first && filled($itemImage);
                        $marginalia = collect(data_get($item, 'marginalia', []));
                    @endphp

                        <article
                            class="eser-index-row {{ $isFeatured ? 'eser-index-row-featured' : '' }}"
                        >
                            @if (! $isFeatured)
                                <span
                                    class="eser-index-numeral"
                                    aria-hidden="true"
                                >
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            @endif

                            <div
                                class="{{ $isFeatured && $marginalia->isNotEmpty() ? 'eser-marginalia-layout' : '' }}"
                            >
                                <div>
                                    @if ($isFeatured)
                                        <x-capell-block-library::picture-link
                                            :url="$itemUrl"
                                        >
                                            <x-capell::image-source
                                                :image="$itemImage"
                                                alt="{{ $itemAlt }}"
                                                width="1400"
                                                height="600"
                                                loading="lazy"
                                                decoding="async"
                                                class="eser-index-figure"
                                            />
                                        </x-capell-block-library::picture-link>
                                    @endif

                                    @if (filled($author))
                                        <p class="eser-index-byline">{{ $author }}</p>
                                    @endif

                                    <h3 class="eser-index-title">
                                        @if (filled($itemUrl))
                                            <a
                                                class="eser-title-link"
                                                href="{{ $itemUrl }}"
                                            >
                                                {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                                            </a>
                                        @else
                                            {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                                        @endif
                                    </h3>

                                    @if ($isFeatured)
                                        <p
                                            class="eser-index-dek {{ Str::length((string) data_get($item, 'summary', data_get($item, 'dek', ''))) >= 200 ? 'eser-dropcap' : '' }}"
                                        >
                                            {{ data_get($item, 'summary', data_get($item, 'dek', '')) }}
                                        </p>
                                    @else
                                        <p class="eser-index-dek">
                                            {{ data_get($item, 'summary', data_get($item, 'dek', '')) }}
                                        </p>
                                    @endif
                                </div>

                                @if ($isFeatured && $marginalia->isNotEmpty())
                                    <aside
                                        class="eser-marginalia"
                                        aria-label="{{ __('capell-theme-blog::sections.essay_index.marginalia_label') }}"
                                    >
                                        @foreach ($marginalia as $note)
                                            <p class="eser-marginalia-note">{{ $note }}</p>
                                        @endforeach
                                    </aside>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
