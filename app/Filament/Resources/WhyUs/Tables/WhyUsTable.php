<?php

namespace App\Filament\Resources\WhyUs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WhyUsTable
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
                TextColumn::make('description_en')
                    ->label('Description (EN)')
                    ->getStateUsing(fn ($record) => $record->getTranslation('description', 'en', false))
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('description_id')
                    ->label('Description (ID)')
                    ->getStateUsing(fn ($record) => $record->getTranslation('description', 'id', false))
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('description_zh')
                    ->label('Description (ZH)')
                    ->getStateUsing(fn ($record) => $record->getTranslation('description', 'zh', false))
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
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
