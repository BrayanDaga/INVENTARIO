<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    protected $fillable = ['name', 'description', 'price', 'cost', 'stock', 'category_id', 'supplier_id'];

    // Método para calcular el valor total del inventario del producto
    public function getTotalInventoryValue(): float
    {
        return $this->stock * $this->cost;
    }

    /**
     * Get all of the inventoryMovements for the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function scopeLowStock(Builder $query, int $threshold = 10): Builder{
        return $query->where('stock', '<=', $threshold);
    }


}
