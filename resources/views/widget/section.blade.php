@php
    // The settings of the widget, with the picture somebody chose for a hero.
    $section = is_array($sectionMeta ?? null) ? $sectionMeta : (is_array($widget->meta ?? null) ? $widget->meta : []);
    $type = is_string($section['type'] ?? null) ? $section['type'] : '';
    $variant = is_string($section['variant'] ?? null) ? $section['variant'] : '';
    $variantViews = [
        'hero:article' => 'hero--article',
        'hero:page' => 'hero--page',
        'content-listing:grid' => 'content-listing--grid',
        'essay-index:marginalia' => 'essay-index--marginalia',
        'author-profiles:bibliography' => 'author-profiles--bibliography',
        'serialized-chapters:compact' => 'serialized-chapters--compact',
        'issue-contents:numbered' => 'issue-contents--numbered',
        'quote-context:medallion-left' => 'quote-context--medallion-left',
        'contextual-glossary:compact' => 'contextual-glossary--compact',
        'scroll-position-menu:left-rail' => 'scroll-position-menu--left-rail',
    ];
    $view = $variantViews[$type . ':' . $variant] ?? $type;
    // Without its form, the subscription panel still shows the plans the owner listed.
    $hasOwnItems = filled($section['items'] ?? $section['plans'] ?? null);
@endphp

@if ((($optionalSectionAvailable ?? true) || $hasOwnItems) && $view !== '' && view()->exists('capell-theme-blog::sections.' . $view))
    <div class="eser-shell contents">
        @include('capell-theme-blog::sections.' . $view, ['section' => $section])
    </div>
@endif
