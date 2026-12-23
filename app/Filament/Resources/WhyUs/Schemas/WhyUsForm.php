<?php

namespace App\Filament\Resources\WhyUs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WhyUsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                TextInput::make('description'),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('why-us')
                    ->required(),
            ]);
    }
}
