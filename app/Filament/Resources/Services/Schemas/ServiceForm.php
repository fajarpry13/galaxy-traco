<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Judul Layanan')
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->required(),
                FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->disk('public')
                    ->directory('services')
                    ->visibility('public')
                    ->helperText('Kosongkan untuk memakai gambar bawaan.'),
                FileUpload::make('image_icon')
                    ->label('Ikon')
                    ->image()
                    ->disk('public')
                    ->directory('services/icons')
                    ->visibility('public')
                    ->helperText('Kosongkan untuk memakai ikon bawaan.'),
            ]);
    }
}
