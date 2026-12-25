<?php

namespace App\Filament\Resources\Categories\Tables;

use Illuminate\Support\HtmlString;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\Admin\Category;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Category Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('products_count')
                    ->label('Products Number')
                    ->counts('products')
                    ->sortable()
                    ->width('550px'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->extraAttributes([
                        'style' => 'color: red !important;',
                    ])
                    ->modalContent(function (Category $record) {
                        $products = $record->products()->pluck('name');

                        // Show the default Filament message if there are no products.
                        if ($products->isEmpty()) {
                            return null;
                        }

                        $productList = '';

                        foreach ($products as $product) {
                            $productList .= '<li style="color: #6b7280; font-style: italic;">' . e($product) . '</li>';
                        }

                        return new HtmlString(
                            '<div>
                                <p>
                                    Are you sure you want to delete category <strong>' . e($record->name) . '</strong>?
                                </p>

                                <p style="color: #dc2626; font-weight: 600;">
                                    The following products will also be deleted: (' . $products->count() . ')
                                </p>

                                <ul style="padding-left: 25px; margin-top: 8px;">
                                    ' . $productList . '
                                </ul>
                            </div>'
                        );
                    })
                    ->before(function (Category $record) {
                        $record->products()->get()->each->delete();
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
