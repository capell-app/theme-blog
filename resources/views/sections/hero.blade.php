@php
    use Capell\Core\Contracts\Media\MediaContract;
    use Capell\Core\Support\Security\PublicUrlSanitizer;
    use Capell\ThemeBlog\Support\Byline;

    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $heading = data_get($section, 'heading', data_get($section, 'title'));
    $summary = data_get($section, 'summary', data_get($section, 'description'));
    $actions = collect(data_get($section, 'actions', []))
        ->filter(fn (mixed $action): bool => filled(data_get($action, 'label')))
        ->values();

    if ($actions->isEmpty()) {
        $actions = collect([
            [
                'label' => data_get($section, 'primary_label'),
                'url' => data_get($section, 'primary_url', data_get($section, 'primary.href')),
                'style' => 'primary',
            ],
            [
                'label' => data_get($section, 'secondary_label'),
                'url' => data_get($section, 'secondary_url', data_get($section, 'secondary.href')),
                'style' => 'secondary',
            ],
        ]);
    }

    $actions = $actions
        ->map(fn (mixed $action): array => [
            'label' => data_get($action, 'label'),
            'url' => PublicUrlSanitizer::sanitize(data_get($action, 'url', data_get($action, 'href'))),
            'style' => data_get($action, 'style'),
        ])
        ->filter(fn (array $action): bool => filled($action['label']) && filled($action['url']))
        ->values();

    $mediaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'mediaUrl', data_get($section, 'media_url')));
    $mediaAlt = data_get($section, 'mediaAlt', data_get($section, 'media_alt'));
    $variant = $variant ?? (string) data_get($section, 'variant', '');
    $trail = collect(data_get($section, 'trail', []))
        ->map(fn (mixed $crumb): array => ['label' => data_get($crumb, 'label'), 'url' => PublicUrlSanitizer::sanitize(data_get($crumb, 'url'))])
        ->filter(fn (array $crumb): bool => filled($crumb['label']) && filled($crumb['url']))
        ->values();
    // An article opens on the page's own picture when its section has none.
    $pagePicture = $variant === 'article' && blank($mediaUrl) ? ($pageStory->picture ?? null) : null;
    $caption = data_get($section, 'caption');
    $isLead = $variant !== 'article' && $variant !== 'page' && filled($mediaUrl);
    $hasContent = filled($eyebrow) || filled($heading) || filled($summary) || $actions->isNotEmpty() || filled($mediaUrl);
@endphp

@if ($hasContent)
    <section
        @class([
            'eser-section eser-hero',
            'eser-hero-lead' => $isLead,
            'eser-hero-article' => $variant === 'article',
            'eser-hero-page' => $variant === 'page',
            'eser-hero-page-picture' => $pagePicture !== null,
        ])
    >
        <div class="eser-section-inner">
            <div class="eser-hero-copy">
                @if ($trail->isNotEmpty())
                    <nav
                        class="eser-trail"
                        aria-label="{{ __('capell-frontend::generic.breadcrumbs') }}"
                    >
                        <ol>
                            @foreach ($trail as $crumb)
                                <li>
                                    <a
                                        href="{{ $crumb['url'] }}"
                                        >{{ $crumb['label'] }}</a
                                    >
                                </li>
                            @endforeach
                        </ol>
                    </nav>
                @endif
                @if (filled($eyebrow))
                    <p class="eser-eyebrow">{{ $eyebrow }}</p>
                @endif
                @if (filled($heading))
                    <{{ $headingLevel ?? 'h1' }}>
                        @if ($isLead && filled(PublicUrlSanitizer::sanitize(data_get($section, 'url'))))
                            <a
                                class="eser-title-link"
                                href="{{ PublicUrlSanitizer::sanitize(data_get($section, 'url')) }}"
                                >{{ $heading }}</a
                            >
                        @else
                            {{ $heading }}
                        @endif
                    </{{ $headingLevel ?? 'h1' }}>
                @endif
                @if (filled($summary))
                    <p class="eser-summary">{{ $summary }}</p>
                @endif

                @include('capell-theme-blog::sections.partials.byline', [
                    'initials' => $variant === 'article',
                    'byline' => Byline::from(
                        $section,
                        $variant === 'article' ? ($pageStory->minutes ?? 0) : 0,
                        $variant === 'article' ? ($pageStory->published ?? null) : null,
                    ),
                ])

                @if ($actions->isNotEmpty())
                    <div class="eser-actions">
                        @foreach ($actions as $action)
                            <a
                                class="eser-button {{ data_get($action, 'style') === 'secondary' ? 'eser-button-quiet' : '' }}"
                                href="{{ $action['url'] }}"
                            >
                                {{ $action['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (filled($mediaUrl) || $pagePicture !== null)
                <figure class="eser-hero-figure">
                    @if ($pagePicture instanceof MediaContract)
                        <x-capell::media
                            :media="$pagePicture"
                            :alt="filled($mediaAlt) ? $mediaAlt : null"
                            width="1600"
                            height="900"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            sizes="(min-width: 1216px) 1136px, 100vw"
                            class="eser-hero-media"
                        />
                    @else
                        <x-capell-block-library::picture-link
                            :url="$isLead && filled($heading) ? PublicUrlSanitizer::sanitize(data_get($section, 'url')) : null"
                        >
                            <x-capell::image-source
                                :image="$pagePicture ?? $mediaUrl"
                                :alt="filled($mediaAlt) ? $mediaAlt : null"
                                width="1600"
                                height="900"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                                class="eser-hero-media"
                            />
                        </x-capell-block-library::picture-link>
                    @endif
                    @if (filled($caption))
                        <figcaption class="eser-caption">
                            {{ $caption }}
                        </figcaption>
                    @endif
                </figure>
            @endif
        </div>
    </section>
@endif
