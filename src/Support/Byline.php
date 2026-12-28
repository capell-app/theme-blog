<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Support;

use Capell\Core\Support\Dates\DisplayDate;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

/**
 * Who wrote a story, when, how long it takes to read and what it is about, from the words an owner filled in.
 * Every part may be empty: the line then leaves it out.
 */
final readonly class Byline
{
    /**
     * @param  list<string>  $facts  the parts written after the author: date, reading time, issue
     */
    private function __construct(
        public string $author,
        public string $authorLine,
        public ?string $authorUrl,
        public string $initials,
        public string $date,
        public string $datetime,
        public array $facts,
        public string $topic,
        public ?string $topicUrl,
    ) {}

    /**
     * @param  int  $minutes  the reading time worked out from the page, used when the owner gave none
     */
    public static function from(mixed $story, int $minutes = 0, ?CarbonImmutable $published = null): self
    {
        $author = self::text($story, 'author') ?: self::text($story, 'authorName');
        $name = self::name($author);
        $written = self::text($story, 'publishedAt') ?: self::text($story, 'datePublished');
        $date = $written === '' ? $published : rescue(static fn (): CarbonImmutable => CarbonImmutable::parse($written), null, false);
        $given = self::text($story, 'readingMinutes');
        $minutes = is_numeric($given) ? (int) $given : $minutes;

        return new self(
            author: $author,
            authorLine: match (true) {
                $author === '' => self::text($story, 'byline'),
                $name !== $author => $author,
                default => __('capell-theme-blog::sections.byline.author', ['name' => $author]),
            },
            authorUrl: PublicUrlSanitizer::sanitize(data_get($story, 'authorUrl')),
            initials: self::initials($name),
            date: $date === null ? $written : DisplayDate::write($date, self::dateFormat()),
            datetime: $date === null ? '' : $date->toDateString(),
            facts: array_values(array_filter([
                $minutes > 0 ? trans_choice('capell-theme-blog::sections.byline.minutes', $minutes, ['count' => $minutes]) : '',
                self::text($story, 'issue'),
            ], static fn (string $fact): bool => $fact !== '')),
            topic: self::text($story, 'topic'),
            topicUrl: PublicUrlSanitizer::sanitize(data_get($story, 'topicUrl')),
        );
    }

    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name), flags: PREG_SPLIT_NO_EMPTY) ?: [];
        $ends = count($words) > 1 ? [$words[0], $words[count($words) - 1]] : $words;

        return Str::upper(implode('', array_map(static fn (string $word): string => Str::substr($word, 0, 1), $ends)));
    }

    /**
     * What a search engine reads about a dated story.
     *
     * @return array<string, mixed>
     */
    public static function schema(mixed $story): array
    {
        $author = self::text($story, 'author') ?: self::text($story, 'authorName');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => self::text($story, 'title') ?: self::text($story, 'name'),
            'description' => self::text($story, 'summary') ?: self::text($story, 'description'),
            'datePublished' => self::text($story, 'publishedAt') ?: self::text($story, 'datePublished'),
            'url' => (string) PublicUrlSanitizer::sanitize(data_get($story, 'url', data_get($story, 'href'))),
            ...($author === '' ? [] : ['author' => ['@type' => 'Person', 'name' => self::name($author)]]),
        ];
    }

    public function isEmpty(): bool
    {
        return $this->authorLine === '' && $this->date === '' && $this->facts === [] && $this->topic === '';
    }

    /**
     * The name alone, when an owner typed the word before it too: "By Ada Lund", "Translated by Ada Lund", or the word
     * that the language of the page uses.
     */
    private static function name(string $author): string
    {
        $word = trim(Str::before(__('capell-theme-blog::sections.byline.author'), ':name'));
        $typed = '(?i:(?:\p{L}+\s+)?by)' . ($word === '' ? '' : '|' . preg_quote($word, '/'));

        return preg_replace('/^(?:' . $typed . ')\s+/u', '', $author) ?? $author;
    }

    private static function dateFormat(): string
    {
        $format = config('capell-frontend.date_format');

        return is_string($format) && $format !== '' ? $format : DisplayDate::dateFormat();
    }

    private static function text(mixed $story, string $key): string
    {
        $value = data_get($story, $key);

        return is_scalar($value) ? trim((string) $value) : '';
    }
}
