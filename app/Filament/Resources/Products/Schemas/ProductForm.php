<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Select::make('category_id')
                    ->label('Category')
                    ->options(Category::pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('purity_percentage')
                    ->numeric()
                    ->suffix('%'),
                TextInput::make('moisture_percentage')
                    ->numeric()
                    ->suffix('%'),
                TextInput::make('moq_kg')
                    ->label('MOQ (kg)')
                    ->numeric(),
                TextInput::make('origin'),
                TextInput::make('drying_method'),
                TextInput::make('packaging'),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('products'),
                Toggle::make('is_featured')
                    ->label('Featured Product'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
