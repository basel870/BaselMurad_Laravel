<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Admin\Category;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getRedirectUrl(): string
    {
        $perPage = session()->get('filament.tables.' . hash('sha256', ListCategories::class) . '.per_page', 5);

        $total = Category::count();
        $lastPage = ($perPage === 'all') ? 1 : max(1, (int) ceil($total / max(1, (int) $perPage)));

        return CategoryResource::getUrl('index', ['page' => $lastPage,]);
    }
}
