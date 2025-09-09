<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'stock_quantity',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // العلاقة مع الفئة
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // العلاقة مع عناصر الطلبات
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // العلاقة مع عناصر السلة
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // الحصول على المنتجات النشطة فقط
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // التحقق من توفر المنتج
    public function isInStock($quantity = 1)
    {
        return $this->stock_quantity >= $quantity;
    }
}
