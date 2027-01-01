<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Support;

use Capell\Core\Actions\ResolveImageSourceDataAction;
use Capell\Core\Contracts\Media\MediaContract;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\FoundationTheme\Actions\ResolvePublicImageAction;
use Capell\LayoutBuilder\Models\Widget;
use Illuminate\Support\Facades\Storage;

/** The address of a picture an owner uploaded for a section, else the address that was typed or seeded. */
final class UploadedPicture
{
    /** Where pictures uploaded in this theme's sections are kept. */
    public const string DISK = 'public';

    public static function url(mixed $upload, mixed $address): ?string
    {
        return PublicUrlSanitizer::sanitize(is_string($upload) && $upload !== '' ? self::withoutSite(Storage::disk(self::DISK)->url($upload)) : $address);
    }

    /**
     * What is set on the widget of a section, as its view draws it.
     *
     * @return array<array-key, mixed>
     */
    public static function inSection(mixed $widget): array
    {
        $section = $widget instanceof Widget && is_array($widget->meta) ? $widget->meta : [];

        return $widget instanceof Widget && ($section['type'] ?? null) === 'hero' ? self::inHero($widget, $section) : $section;
    }

    /**
     * The picture somebody chose for the whole widget, in the names the hero draws: it goes before the one the
     * section came with. What it shows is typed in the section, beside it.
     *
     * @param  array<array-key, mixed>  $section
     * @return array<array-key, mixed>
     */
    private static function inHero(Widget $widget, array $section): array
    {
        $media = $widget->relationLoaded('image') ? $widget->getRelation('image') : null;
        $chosen = ResolvePublicImageAction::run($widget, $media);
        $picture = $chosen instanceof MediaContract ? ResolveImageSourceDataAction::run($chosen, $chosen) : $chosen;
        $address = $picture?->media?->getUrl() ?? $picture?->url;

        if (! is_string($address) || $address === '') {
            return $section;
        }

        return [...$section, 'mediaUrl' => self::withoutSite($address)];
    }

    /** Without the site's own address in front: a full one is not drawn on a site without https. */
    private static function withoutSite(string $address): string
    {
        $site = rtrim(url('/'), '/') . '/';

        return str_starts_with($address, $site) ? '/' . substr($address, strlen($site)) : $address;
    }
}
