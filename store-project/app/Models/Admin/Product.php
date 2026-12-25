<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'category_id', 'quantity', 'price', 'description', 'image'])]
class Product extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::updated(function (Product $product) {
            if ($product->wasChanged('image')) {
                $oldImage = $product->getOriginal('image');

                if ($oldImage && $oldImage !== $product->image) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
        });

        static::deleting(function (Product $product) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
