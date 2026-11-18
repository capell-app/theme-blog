@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $currentTitle = data_get($section, 'currentTitle', data_get($section, 'current_title'));
    $previous = data_get($section, 'previous');
    $next = data_get($section, 'next');
    $previousUrl = PublicUrlSanitizer::sanitize(data_get($previous, 'url'));
    $nextUrl = PublicUrlSanitizer::sanitize(data_get($next, 'url'));
    $hasPrevious = filled(data_get($previous, 'title')) && filled($previousUrl);
    $hasNext = filled(data_get($next, 'title')) && filled($nextUrl);
    $hasContent = $hasPrevious || $hasNext || filled($currentTitle);
@endphp

{{--
    serialized-chapters-navigator, compact variant — prev/next pager only,
    no rendered chapter index. Used on surfaces (e.g. a single-chapter
    detail page) that have no room for the full contents list.
--}}
@if ($hasContent)
    <section
        id="serialized-chapters"
        class="eser-section eser-section-compact"
    >
        <div class="eser-section-inner">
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
        </div>
    </section>
@endif
