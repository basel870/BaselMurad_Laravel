<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Admin\Product;
use App\Filament\Resources\Products\Pages\ListProducts;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function getRedirectUrl(): string
    {
        $perPage = session()->get(
            'filament.tables.' . hash('sha256', ListProducts::class) . '.per_page', 5
        );

        $total = Product::count();
        $lastPage = ($perPage === 'all') ? 1 : max(1, (int) ceil($total / max(1, (int) $perPage)));

        return ProductResource::getUrl('index', [
            'page' => $lastPage,
        ]);
    }
}
