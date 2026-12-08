<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\CreateRecord;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;

class CreateArticle extends CreateRecord
{
    use Translatable;

    public function getHeaderActions(): array
    {
        return [
                LocaleSwitcher::make(),
                CreateAction::make(),
        ];    
    }
    protected static string $resource = ArticleResource::class;
}
