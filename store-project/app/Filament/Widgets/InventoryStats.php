<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Admin\Category;
use App\Models\Admin\Product;

class InventoryStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalStock = Product::sum('quantity');

        $inventoryValue = Product::query()
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as total')
            ->value('total');

        return [
            Stat::make('Total Products', $totalProducts)
                ->description('All products in the store')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Total Categories', $totalCategories)
                ->description('All product categories')
                ->descriptionIcon('heroicon-m-tag')
                ->color('success'),

            Stat::make('Total Stock', number_format($totalStock))
                ->description('Total available product quantity')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('warning'),

            Stat::make('Inventory Value', '$' . number_format((float) $inventoryValue, 2))
                ->description('Total price multiplied by quantity')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),
        ];
    }
}
