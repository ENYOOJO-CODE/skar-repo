<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'featured'];

    /**
     * Returns the public URL for the product image.
     * Store images in: storage/app/public/products/filename.jpg
     * Then run: php artisan storage:link
     */
    public function imageUrl(): ?string
    {
        if (!$this->image) return null;
        return asset('storage/' . $this->image);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
