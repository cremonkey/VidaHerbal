<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Imports\ProductImport;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('downloadTemplate')
                ->label('Download Template')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function () {
                    $headers = [
                        'name',
                        'slug',
                        'category',
                        'description',
                        'purity_percentage',
                        'moisture_percentage',
                        'moq_kg',
                        'origin',
                        'drying_method',
                        'packaging',
                        'is_featured',
                        'image'
                    ];
                    
                    $exampleData = [
                        [
                            'Egyptian Paprika',
                            'egyptian-paprika',
                            'Spices',
                            'Premium quality Egyptian paprika, rich in flavor and vibrant color. Perfect for culinary use.',
                            '99.5',
                            '8.0',
                            '100',
                            'Egypt',
                            'Sun-dried',
                            '25kg PP bags',
                            'yes',
                            'paprika.jpg'
                        ],
                        [
                            'Cumin Seeds',
                            'cumin-seeds',
                            'Seeds',
                            'High quality cumin seeds with strong aroma. Ideal for spice blends and cooking.',
                            '98.0',
                            '9.0',
                            '500',
                            'Egypt',
                            'Machine-dried',
                            '50kg jute bags',
                            'no',
                            'cumin.jpg'
                        ],
                    ];
                    
                    return \Maatwebsite\Excel\Facades\Excel::download(
                        new class($headers, $exampleData) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings {
                            public function __construct(private array $headers, private array $data) {}
                            public function array(): array { return $this->data; }
                            public function headings(): array { return $this->headers; }
                        },
                        'products_import_template.xlsx'
                    );
                }),
            Actions\Action::make('import')
                ->label('Import Products')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\FileUpload::make('file')
                        ->label('Excel File')
                        ->disk('local')
                        ->directory('imports')
                        ->acceptedFileTypes(['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'])
                        ->required(),
                ])
                ->action(function (array $data) {
                    try {
                        // Get the full path to the uploaded file
                        $filePath = storage_path('app/' . $data['file']);
                        
                        \Maatwebsite\Excel\Facades\Excel::import(new ProductImport(), $filePath);
                        
                        Notification::make()
                            ->title('Products imported successfully!')
                            ->success()
                            ->send();
                            
                        // Refresh the page to show new products
                        redirect()->route('filament.admin.resources.products.index');
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
