<?php

namespace App\Filament\Resources\QuoteRequests\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuoteRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled(),
                TextInput::make('email')
                    ->disabled(),
                TextInput::make('company')
                    ->disabled(),
                TextInput::make('phone')
                    ->disabled(),
                TextInput::make('product_interest')
                    ->disabled(),
                Textarea::make('message')
                    ->rows(5)
                    ->disabled()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'completed' => 'Completed',
                    ])
                    ->required(),
                Toggle::make('is_read')
                    ->label('Mark as Read'),
                Placeholder::make('created_at')
                    ->label('Submitted At')
                    ->content(fn ($record) => $record?->created_at?->format('M d, Y h:i A')),
            ]);
    }
}
