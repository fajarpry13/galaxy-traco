<?php

namespace App\Filament\Resources\Workflows\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class WorkflowForm
{
    public static function configure(Schema $schema): Schema
    {
         return $schema->components([
        FileUpload::make('image.id')->label('Gambar ID')
            ->image()->disk('public')->directory('workflow/id'),
        FileUpload::make('image.en')->label('Gambar EN')
            ->image()->disk('public')->directory('workflow/en'),
        FileUpload::make('image.zh')->label('Gambar ZH')
            ->image()->disk('public')->directory('workflow/zh'),
    ]);
    }
}
