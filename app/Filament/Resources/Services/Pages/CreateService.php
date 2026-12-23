<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions\CreateAction;
use LaraZeus\SpatieTranslatable\Resources\Pages\CreateRecord\Concerns\Translatable;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;

class CreateService extends CreateRecord
{
    use Translatable;
    public function getHeaderActions(): array
    {
        return [
                LocaleSwitcher::make(),
                CreateAction::make(),
        ];    
    }

    protected static string $resource = ServiceResource::class;
}
