@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $issueLabel = data_get($section, 'issueLabel', data_get($section, 'issue_label'));
    $items = collect(data_get($section, 'items', data_get($section, 'entries', [])));
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $hasContent = filled($heading) || filled($summary) || $items->isNotEmpty();
@endphp

{{--
    issue-contents-table-of-contents, numbered variant — a flat running
    numeral listing rather than section-grouped headings, closer to a
    printed masthead's plain page listing.
--}}
@if ($hasContent)
    <section
        id="issue-contents"
        class="eser-section eser-section-shade"
    >
        <div class="eser-section-inner">
            @if (filled($eyebrow) || filled($issueLabel ?? null))
                <p class="eser-eyebrow">
                    {{ $eyebrow }}
                    @if (filled($eyebrow) && filled($issueLabel ?? null))
                        &middot;
                    @endif
                    {{ $issueLabel ?? '' }}
                </p>
            @endif
            @if (filled($heading))
                <h2>{{ $heading }}</h2>
                <hr class="eser-heading-rule" />
            @endif
            @if (filled($summary))
                <p class="eser-summary">{{ $summary }}</p>
            @endif

            @if ($items->isNotEmpty())
                <ol class="eser-toc-numbered">
                    @foreach ($items as $item)
                        @php
                        $itemUrl = PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')));
                        $author = data_get($item, 'author', data_get($item, 'byline'));
                    @endphp
                        <li class="eser-toc-item">
                            <span
                                class="eser-index-numeral"
                                aria-hidden="true"
                            >
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="eser-toc-title">
                                @if (filled($itemUrl))
                                    <a
                                        class="eser-title-link"
                                        href="{{ $itemUrl }}"
                                    >
                                        {{ data_get($item, 'title', '') }}
                                    </a>
                                @else
                                    {{ data_get($item, 'title', '') }}
                                @endif
                            </span>
                            @if (filled($author))
                                <span
                                    class="eser-toc-author"
                                    >{{ $author }}</span
                                >
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
@endif
