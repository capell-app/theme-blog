@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $quote = data_get($section, 'quote', data_get($section, 'text'));
    $name = data_get($section, 'attributionName', data_get($section, 'name'));
    $role = data_get($section, 'attributionRole', data_get($section, 'role'));
    $portrait = PublicUrlSanitizer::sanitize(data_get($section, 'attributionImage', data_get($section, 'image')));
@endphp

{{-- One passage set large on a dark band, with who said it. The medallion-left variant puts the speaker first. --}}
@if (filled($quote))
    <section
        id="quote-context"
        class="eser-section eser-band"
    >
        <div class="eser-section-inner">
            <figure
                @class(['eser-extract', 'eser-extract-start' => ($variant ?? null) === 'medallion-left'])
            >
                <blockquote>
                    <p>{{ $quote }}</p>
                </blockquote>

                @if (filled($name) || filled($role))
                    <figcaption>
                        @if (filled($portrait))
                            <x-capell::image-source
                                :image="$portrait"
                                alt=""
                                width="64"
                                height="64"
                                loading="lazy"
                                decoding="async"
                                class="eser-portrait"
                            />
                        @endif
                        @if (filled($name))
                            <strong>{{ $name }}</strong>
                        @endif
                        @if (filled($role))
                            <span>{{ $role }}</span>
                        @endif
                    </figcaption>
                @endif
            </figure>
        </div>
    </section>
@endif
