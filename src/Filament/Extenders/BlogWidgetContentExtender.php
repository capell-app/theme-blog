<?php

declare(strict_types=1);

namespace Capell\ThemeBlog\Filament\Extenders;

use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPart;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPicture;
use Capell\LayoutBuilder\Filament\Components\Forms\WidgetFileUpload;
use Capell\ThemeBlog\Support\UploadedPicture;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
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
    private const string LINK_PATTERN = '/^(?:\/(?!\/)|#|https?:\/\/|mailto:|tel:)/i';

    /** @return list<Component> */
    #[Override]
    public function contentComponents(Schema $schema, string $component): array
    {
        return match ($component) {
            'capell.widget.blog.hero' => [...$this->byline(), WidgetPart::drawsGeneralPicture('mediaUrl'), WidgetPart::group($this->word('picture_part'), [$this->line('meta.mediaAlt', 'picture_alt')]), WidgetPart::group($this->word('buttons'), [$this->buttons()])],
            'capell.widget.blog.issue-contents' => $this->cover(),
            'capell.widget.blog.cta' => [...$this->words(), $this->buttons()],
            'capell.widget.blog.essay-index',
            'capell.widget.blog.issue-archive',
            'capell.widget.blog.author-profiles',
            'capell.widget.blog.subscription-panel',
            'capell.widget.blog.editorial-statement',
            'capell.widget.blog.serialized-chapters',
            'capell.widget.blog.contextual-glossary',
            'capell.widget.blog.features',
            'capell.widget.blog.proof',
            'capell.widget.blog.content-listing' => $this->words(),
            default => [],
        };
    }

    /** @return list<Component> */
    private function words(): array
    {
        return [
            $this->line('meta.heading', 'heading'),
            Textarea::make('meta.summary')->label($this->word('summary'))->rows(3)->maxLength(1000),
        ];
    }

    /** A button keeps what it has besides its words and link, such as its style. */
    private function buttons(): Repeater
    {
        return Repeater::make('meta.actions')
            ->label($this->word('buttons'))
            ->schema([
                $this->line('label', 'button_label'),
                $this->link('url', 'button_link'),
                Hidden::make('style'),
            ])
            ->defaultItems(0)
            ->reorderable()
            ->collapsed()
            ->itemLabel(static fn (array $state): ?string => is_string($state['label'] ?? null) ? $state['label'] : null);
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
            $this->link('meta.topicUrl', 'topic_link'),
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

    private function link(string $path, string $word): TextInput
    {
        return $this->line($path, $word)
            ->maxLength(2048)
            ->regex(self::LINK_PATTERN)
            ->validationMessages(['regex' => $this->word('link_invalid')]);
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
