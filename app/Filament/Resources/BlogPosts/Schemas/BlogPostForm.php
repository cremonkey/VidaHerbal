<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('excerpt')
                    ->required()
                    ->rows(3),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('featured_image')
                    ->image()
                    ->disk('public')
                    ->directory('blog'),
                Select::make('category')
                    ->options([
                        'Health & Wellness' => 'Health & Wellness',
                        'Industry Trends' => 'Industry Trends',
                        'Product Spotlight' => 'Product Spotlight',
                        'Sustainability' => 'Sustainability',
                    ]),
                DateTimePicker::make('published_at')
                    ->label('Publish Date'),
            ]);
    }
}
