<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Resources\Products\ProductResource;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->visibility('public')
                    ->width('24px')
                    ->height('24px')
                    ->extraImgAttributes([
                        'style' => 'width: 24px; height: 24px; object-fit: contain; transform: scale(1.7);',
                    ]),

                TextColumn::make('name')
                    ->label('Product Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category Name')
                    ->sortable(),

                TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Filter by Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->url(fn($record, $livewire) => ProductResource::getUrl('edit', [
                        'record' => $record,
                        'page' => $livewire->getTablePage(),
                    ])),
                DeleteAction::make()
                    ->extraAttributes([
                        'style' => 'color: red !important;',
                    ])
                    ->after(function ($livewire): void {
                        $totalRecords = $livewire->getFilteredTableQuery()->count();
                        $perPage = (int) $livewire->getTableRecordsPerPage();

                        $lastPage = max(1, (int) ceil($totalRecords / $perPage));

                        if ((int) $livewire->getTablePage() > $lastPage) {
                            $livewire->setPage($lastPage);
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->after(function ($livewire): void {
                            $totalRecords = $livewire->getFilteredTableQuery()->count();
                            $perPage = (int) $livewire->getTableRecordsPerPage();

                            $lastPage = max(1, (int) ceil($totalRecords / $perPage));

                            if ((int) $livewire->getTablePage() > $lastPage) {
                                $livewire->setPage($lastPage);
                            }
                        }),
                ]),
            ])
            ->defaultPaginationPageOption(5)
            ->paginationPageOptions([5, 10, 15]);
    }
}
