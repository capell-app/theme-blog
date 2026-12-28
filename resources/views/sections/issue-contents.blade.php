@php
    use Capell\ThemeBlog\Support\UploadedPicture;

    $issueLabel = data_get($section, 'issueLabel', data_get($section, 'issue_label'));
    $items = collect(data_get($section, 'items', data_get($section, 'entries', [])));
    $isNumbered = ($variant ?? data_get($section, 'variant')) === 'numbered';
    $hasContent = filled(data_get($section, 'heading')) || filled(data_get($section, 'summary')) || $items->isNotEmpty();
@endphp

{{-- One issue: its cover beside the list of every piece in it. The numbered variant counts the pieces. --}}
@if ($hasContent || filled(UploadedPicture::url(data_get($section, 'coverUpload'), data_get($section, 'image'))))
    <section
        id="issue-contents"
        class="eser-section eser-section-tint"
    >
        <div
            @class(['eser-section-inner', 'eser-issue' => filled(UploadedPicture::url(data_get($section, 'coverUpload'), data_get($section, 'image')))])
        >
            @if (filled(UploadedPicture::url(data_get($section, 'coverUpload'), data_get($section, 'image'))))
                <figure class="eser-issue-cover">
                    <x-capell::image-source
                        :image="UploadedPicture::url(data_get($section, 'coverUpload'), data_get($section, 'image'))"
                        alt="{{ data_get($section, 'imageAlt', '') }}"
                        width="800"
                        height="1000"
                        loading="lazy"
                        decoding="async"
                    />
                    @if (filled(data_get($section, 'caption')))
                        <figcaption class="eser-caption">
                            {{ data_get($section, 'caption') }}
                        </figcaption>
                    @endif
                </figure>
            @endif

            <div>
                @if (filled($issueLabel))
                    <p class="eser-eyebrow">{{ $issueLabel }}</p>
                @endif
                @include('capell-theme-blog::sections.partials.head')

                @if ($items->isNotEmpty())
                    <ol class="eser-contents">
                        @foreach ($items as $item)
                            <li class="eser-contents-row">
                                @if ($isNumbered)
                                    <span
                                        class="eser-contents-kind"
                                        aria-hidden="true"
                                        >{{ $loop->iteration }}</span
                                    >
                                @elseif (filled(data_get($item, 'section')))
                                    <span
                                        class="eser-contents-kind"
                                        >{{ data_get($item, 'section') }}</span
                                    >
                                @endif
                                <span class="eser-contents-title">
                                    @include('capell-theme-blog::sections.partials.story-title')
                                    @if ($isNumbered && filled(data_get($item, 'section')))
                                        <span
                                            class="eser-contents-kind"
                                            >{{ data_get($item, 'section') }}</span
                                        >
                                    @endif
                                </span>
                                @if (filled(data_get($item, 'author', data_get($item, 'byline'))))
                                    <span
                                        class="eser-contents-author"
                                        >{{ data_get($item, 'author', data_get($item, 'byline')) }}</span
                                    >
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </section>
@endif
