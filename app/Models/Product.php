<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'ProductID';

    protected $fillable = [
        'MaterialID', 
        'ProductName',
        'ProductType',
        'Price',
    ];

    protected $appends = ['available_stock'];

    
    public function material()
    {
        return $this->belongsTo(Material::class, 'MaterialID', 'Material_ID');
    }

    
    public function getAvailableStockAttribute(): int
    {
        return $this->material ? (int) $this->material->Stocks : 0;
    }
    
    public function canFulfillQuantity(int $quantity): bool
    {
        return $quantity > 0 && $quantity <= $this->available_stock;
    }
}