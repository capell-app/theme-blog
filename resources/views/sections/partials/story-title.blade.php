{{-- A story's title, linked when the owner gave a safe address. --}}
@if (filled(\Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href')))))
    <a
        class="eser-title-link"
        href="{{ \Capell\Core\Support\Security\PublicUrlSanitizer::sanitize(data_get($item, 'url', data_get($item, 'href'))) }}"
        >{{ data_get($item, 'title', data_get($item, 'name', '')) }}</a
    >
@else
    {{ data_get($item, 'title', data_get($item, 'name', '')) }}
@endif
