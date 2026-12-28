<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Support;

use Capell\Core\Contracts\Media\MediaContract;
use Capell\Core\Data\ImageSourceData;
use Capell\FoundationTheme\Actions\ResolvePublicImageAction;
use Capell\Frontend\Facades\Frontend;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * What the page being read already knows about itself, for the opening of an article. It reads only what the page has
 * loaded, because a public view may not ask the database for more.
 */
final readonly class PageStory
{
    /** A steady reading speed for long text, in words a minute. */
    private const int WORDS_PER_MINUTE = 220;

    public function __construct(
        public int $minutes = 0,
        public ?CarbonImmutable $published = null,
        public MediaContract|ImageSourceData|null $picture = null,
        public string $path = '',
    ) {}

    public static function current(): self
    {
        $path = '/' . trim(request()->path(), '/');

        try {
            $page = Frontend::page();

            // The stored not-found page is drawn as a request for the home page, and it is no link's own page.
            if (Frontend::isError()) {
                $path = '';
            }
        } catch (Throwable) {
            $page = null;
        }

        if (! $page instanceof Model) {
            return new self(path: $path);
        }

        $translation = $page->relationLoaded('translation') ? $page->getRelation('translation') : null;
        $content = data_get($translation, 'content');
        $published = $page->getAttribute('visible_from');
        $published = $published instanceof DateTimeInterface || is_string($published) ? $published : null;

        return new self(
            minutes: self::minutesFor(is_string($content) ? $content : ''),
            published: $published === null ? null : rescue(static fn (): CarbonImmutable => CarbonImmutable::parse($published), null, false),
            picture: ResolvePublicImageAction::run($page, $page->relationLoaded('image') ? $page->getRelation('image') : null),
            path: $path,
        );
    }

    public static function minutesFor(string $html): int
    {
        $words = preg_match_all('/[\p{L}\p{N}]+/u', html_entity_decode(strip_tags(str_replace('<', ' <', $html))));

        return $words === false || $words === 0 ? 0 : max(1, (int) round($words / self::WORDS_PER_MINUTE));
    }
}
