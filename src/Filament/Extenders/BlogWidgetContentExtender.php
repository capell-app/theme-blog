<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Filament\Extenders;

use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPicture;
use Capell\LayoutBuilder\Filament\Components\Forms\WidgetFileUpload;
use Capell\ThemeBlog\Support\UploadedPicture;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Override;

/**
 * The byline of a story and the cover of an issue, as an owner fills them in. Every field may stay empty: the section
 * then leaves that part out, or takes it from the page.
 */
final class BlogWidgetContentExtender implements WidgetContentExtender
{
    private const string LINK_PATTERN = '/^(?:\/(?!\/)|#|https?:\/\/)/i';

    /** @return list<Component> */
    #[Override]
    public function contentComponents(Schema $schema, string $component): array
    {
        return match ($component) {
            'capell.widget.blog.hero' => $this->byline(),
            'capell.widget.blog.issue-contents' => $this->cover(),
            default => [],
        };
    }

    /** @return list<Component> */
    private function byline(): array
    {
        return [
            $this->line('meta.author', 'author'),
            DatePicker::make('meta.publishedAt')->label($this->word('published_at'))->helperText($this->word('published_at_hint')),
            TextInput::make('meta.readingMinutes')
                ->label($this->word('reading_minutes'))
                ->helperText($this->word('reading_minutes_hint'))
                ->integer()
                ->minValue(1)
                ->maxValue(600),
            $this->line('meta.topic', 'topic'),
            $this->line('meta.topicUrl', 'topic_link')
                ->maxLength(2048)
                ->regex(self::LINK_PATTERN)
                ->validationMessages(['regex' => $this->word('link_invalid')]),
            $this->line('meta.caption', 'caption'),
        ];
    }

    /** @return list<Component> */
    private function cover(): array
    {
        return [
            WidgetPicture::make(
                WidgetFileUpload::make('meta.coverUpload')
                    ->label($this->word('cover'))
                    ->disk(UploadedPicture::DISK)
                    ->directory('theme-blog')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']),
                description: [$this->line('meta.imageAlt', 'cover_alt')->helperText($this->word('cover_alt_hint'))],
                more: [$this->line('meta.caption', 'caption')],
                // A cover from a demo or an older site is stored as an address, without a field of its own.
                address: 'meta.image',
            ),
        ];
    }

    private function line(string $path, string $word): TextInput
    {
        return TextInput::make($path)->label($this->word($word))->maxLength(255);
    }

    private function word(string $key): string
    {
        return __('capell-theme-blog::widget_form.' . $key);
    }
}
