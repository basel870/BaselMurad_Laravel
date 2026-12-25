<?php

namespace App\Livewire;

use Filament\Widgets\ChartWidget;
use App\Models\Admin\Category;

class ProductsByCategoryChart extends ChartWidget
{
    protected ?string $heading = 'Products By Category';

    protected function getData(): array
    {
        $categories = Category::withCount('products')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Products',
                    'data' => $categories->pluck('products_count')->toArray(),
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
