<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Overview')
                    ->columnSpanFull()
                    ->columns(3)
                    ->extraAttributes([
                        'class' => 'product-overview-grid',
                    ])
                    ->schema([

                        // Left: Product Details
                        Section::make('Product Details')
                            ->columnSpan(2)
                            ->extraAttributes([
                                'class' => 'product-details-box',
                            ])
                            ->columns(2)
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Product Name')
                                    ->weight('bold')
                                    ->color('primary')
                                    ->size('lg'),

                                TextEntry::make('category.name')
                                    ->label('Category')
                                    ->weight('medium')
                                    ->color('info'),

                                TextEntry::make('quantity')
                                    ->label('Quantity')
                                    ->weight('bold')
                                    ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),

                                TextEntry::make('price')
                                    ->label('Price')
                                    ->money('USD')
                                    ->weight('bold')
                                    ->color('success')
                                    ->size('lg'),

                                TextEntry::make('description')
                                    ->label('Description')
                                    ->placeholder('No description available')
                                    ->color('gray')
                                    ->extraAttributes([
                                        'style' => 'height: 120px; overflow-y: auto;',
                                    ])
                                    ->columnSpanFull(),
                            ]),

                        // Right: Product Image and Dates
                        Section::make('Product Image')
                            ->columnSpan(1)
                            ->extraAttributes([
                                'class' => 'product-image-box',
                            ])
                            ->schema([
                                ImageEntry::make('image')
                                    ->hiddenLabel()
                                    ->disk('public')
                                    ->height(150)
                                    ->extraImgAttributes([
                                        'style' => 'width: 100%; height: 150px; object-fit: contain; margin: 0;',
                                    ]),

                                TextEntry::make('created_at')
                                    ->label('Created At')
                                    ->dateTime('d M Y, h:i A')
                                    ->color('info')
                                    ->weight('medium'),

                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime('d M Y, h:i A')
                                    ->color('success')
                                    ->weight('medium'),
                            ]),
                    ]),
            ]);
    }
}
