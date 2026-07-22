@php
    $section = is_object($widget) && method_exists($widget, 'getAttribute')
        ? (array) $widget->getAttribute('meta')
        : [];
    $type = is_string($section['type'] ?? null) ? $section['type'] : '';
    $variant = is_string($section['variant'] ?? null) ? $section['variant'] : '';
    $variantViews = [
        'essay-index:marginalia' => 'essay-index--marginalia',
        'author-profiles:bibliography' => 'author-profiles--bibliography',
        'serialized-chapters:compact' => 'serialized-chapters--compact',
        'issue-contents:numbered' => 'issue-contents--numbered',
        'quote-context:medallion-left' => 'quote-context--medallion-left',
        'contextual-glossary:compact' => 'contextual-glossary--compact',
        'scroll-position-menu:left-rail' => 'scroll-position-menu--left-rail',
    ];
    $view = $variantViews[$type . ':' . $variant] ?? $type;
@endphp

@if (($optionalSectionAvailable ?? true) && $view !== '' && view()->exists('capell-theme-blog::sections.' . $view))
    <div class="eser-shell contents">
        @include ('capell-theme-blog::sections.' . $view, ['section' => $section])
    </div>
@endif
