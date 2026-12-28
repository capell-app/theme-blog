<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Support;

use Capell\Core\Support\Security\PublicUrlSanitizer;
use Illuminate\Support\Facades\Storage;

/** The address of a picture an owner uploaded for a section, else the address that was typed or seeded. */
final class UploadedPicture
{
    /** Where pictures uploaded in this theme's sections are kept. */
    public const string DISK = 'public';

    public static function url(mixed $upload, mixed $address): ?string
    {
        return PublicUrlSanitizer::sanitize(is_string($upload) && $upload !== '' ? Storage::disk(self::DISK)->url($upload) : $address);
    }
}
