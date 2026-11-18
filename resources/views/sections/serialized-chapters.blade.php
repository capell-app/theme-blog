@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $currentTitle = data_get($section, 'currentTitle', data_get($section, 'current_title'));
    $previous = data_get($section, 'previous');
    $next = data_get($section, 'next');
    $previousUrl = PublicUrlSanitizer::sanitize(data_get($previous, 'url'));
    $nextUrl = PublicUrlSanitizer::sanitize(data_get($next, 'url'));
    $hasPrevious = filled(data_get($previous, 'title')) && filled($previousUrl);
    $hasNext = filled(data_get($next, 'title')) && filled($nextUrl);
    $chapters = collect(data_get($section, 'chapters', []));
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $hasContent = $hasPrevious || $hasNext || filled($currentTitle) || filled($heading) || filled($summary) || $chapters->isNotEmpty();
@endphp

{{--
    serialized-chapters-navigator (Part 2 §B) — a serialized long-form
    piece's chapter-to-chapter navigation: previous/next links either side
    of the current chapter, plus the full chapter index below so a reader
    can jump anywhere in the run. Default variant renders the full index
    inline; the `compact` variant (serialized-chapters--compact.blade.php)
    keeps only the prev/next pair, for surfaces without room for the whole
    contents list.
--}}
@if ($hasContent)
    <section
        id="serialized-chapters"
        class="eser-section"
    >
        <div class="eser-section-inner">
            @if (filled($eyebrow))
                <p class="eser-eyebrow">{{ $eyebrow }}</p>
            @endif
            @if (filled($heading))
                <h2>{{ $heading }}</h2>
                <hr class="eser-heading-rule" />
            @endif
            @if (filled($summary))
                <p class="eser-summary">{{ $summary }}</p>
            @endif

            @if ($hasPrevious || $hasNext || filled($currentTitle))
                <nav
                    class="eser-chapter-pager"
                    aria-label="{{ __('capell-theme-blog::sections.serialized_chapters.pager_label') }}"
                >
                    @if ($hasPrevious)
                        <a
                            class="eser-chapter-pager-link"
                            href="{{ $previousUrl }}"
                        >
                            <span
                                class="eser-chapter-pager-direction"
                                >{{ __('capell-theme-blog::sections.serialized_chapters.previous') }}</span
                            >
                            <span
                                class="eser-chapter-pager-title"
                                >{{ data_get($previous, 'title') }}</span
                            >
                        </a>
                    @else
                        <span
                            class="eser-chapter-pager-link eser-chapter-pager-link-disabled"
                            aria-hidden="true"
                        ></span>
                    @endif

                    @if (filled($currentTitle))
                        <p class="eser-chapter-pager-current">{{ $currentTitle }}</p>
                    @endif

                    @if ($hasNext)
                        <a
                            class="eser-chapter-pager-link eser-chapter-pager-link-next"
                            href="{{ $nextUrl }}"
                        >
                            <span
                                class="eser-chapter-pager-direction"
                                >{{ __('capell-theme-blog::sections.serialized_chapters.next') }}</span
                            >
                            <span
                                class="eser-chapter-pager-title"
                                >{{ data_get($next, 'title') }}</span
                            >
                        </a>
                    @else
                        <span
                            class="eser-chapter-pager-link eser-chapter-pager-link-next eser-chapter-pager-link-disabled"
                            aria-hidden="true"
                        ></span>
                    @endif
                </nav>
            @endif

            @if ($chapters->isNotEmpty())
                <ol class="eser-chapter-index">
                    @foreach ($chapters as $chapter)
                        @php
                        $chapterUrl = PublicUrlSanitizer::sanitize(data_get($chapter, 'url', data_get($chapter, 'href')));
                        $isCurrent = data_get($chapter, 'current', false) === true;
                    @endphp
                        <li>
                            @if ($isCurrent)
                                <span
                                    class="eser-chapter-index-current"
                                    aria-current="true"
                                >
                                    {{ data_get($chapter, 'title', '') }}
                                </span>
                            @elseif (filled($chapterUrl))
                                <a
                                    class="eser-title-link"
                                    href="{{ $chapterUrl }}"
                                >
                                    {{ data_get($chapter, 'title', '') }}
                                </a>
                            @else
                                {{ data_get($chapter, 'title', '') }}
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
@endif
