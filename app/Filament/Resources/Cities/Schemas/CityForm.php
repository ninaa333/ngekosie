<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Str;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('City Image')
                    ->directory('cities')
                    ->disk('public')
                    ->image()
                    ->columnspan(2)
                    ->required(),
                TextInput::make('name')
                    ->label('City Name')
                    ->required()
                    ->live(onBlur: True)
                    ->reactive()
                    ->debounce(500)
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('slug', Str::slug($state));
                    }),
                TextInput::make('slug')
                    ->label('City Slug')
                    ->required(),
            ]);
    }
}