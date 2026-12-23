<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\ArticleStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
             TextInput::make('title')
             ->required(fn ($livewire) => $livewire->activeLocale === 'en'),

RichEditor::make('description')
    ->required(fn ($livewire) => $livewire->activeLocale === 'en')
    ->toolbarButtons([
        'bold',
        'italic',
        'underline',
        'strike',
        'link',
        'codeBlock',
        'bulletList',
        'orderedList',
        ['h1','h2','h3'],
        'blockquote',
    ]),

TextInput::make('slug')
    // ->required(fn ($livewire) => $livewire->activeLocale === 'en')
    ->formatStateUsing(
        fn ($state, $record, $livewire) => $record
            ? $record->getTranslation('slug', $livewire->activeLocale, false)
            : $state
    )
    ->helperText('Kosongkan untuk dibuat otomatis dari judul.')
    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
    ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : null),
                FileUpload::make('image')
                    ->disk('public')
                    ->directory('articles')
                    ->visibility('public')
                    ->image(),
                Select::make('status')
                    ->options(ArticleStatus::class)
                    // ->required()
                    ->default('pending'),
            ]);
    }
}
