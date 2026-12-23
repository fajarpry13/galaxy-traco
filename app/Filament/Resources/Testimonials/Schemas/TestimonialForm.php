<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Dom\Text;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               TextInput::make('name')
               ->required(),
               TextInput::make('job_title')
               ->placeholder('e.g. CEO, Founder, etc.'),
                TextInput::make('description')
                ->placeholder('e.g. This is a testimonial from a satisfied customer.')
                ->required(),
                  TextInput::make('rating')
                  ->numeric()
                  ->maxValue(5)
                
            ]); 
    }
}
