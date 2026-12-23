<?php

namespace App\Filament\Resources\VideoProfiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VideoProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('url_video')
                ->url()
                ->label('Link Video'),
                FileUpload::make('video_file')
                ->label('Upload Video')
                ->directory('videos')
                ->disk('public'),
            ]);
    }
}
