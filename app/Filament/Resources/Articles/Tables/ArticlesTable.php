<?php

namespace App\Filament\Resources\Articles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('title_en')
        ->label('Title (EN)')
        ->getStateUsing(fn ($record) => $record->getTranslation('title', 'en', false)),
    TextColumn::make('title_id')
        ->label('Title (ID)')
        ->getStateUsing(fn ($record) => $record->getTranslation('title', 'id', false)),
    TextColumn::make('title_zh')
        ->label('Title (ZH)')
        ->getStateUsing(fn ($record) => $record->getTranslation('title', 'zh', false)),
                TextColumn::make('description')
                    ->searchable(),
                ImageColumn::make('image'),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
