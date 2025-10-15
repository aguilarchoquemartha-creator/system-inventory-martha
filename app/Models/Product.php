<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Product extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'name',
        'code',
        'description',
        'purchase_price',
        'sale_price',
        'stock',
        'min_stock',
        'category',
        'category_id',
        'unit_id',
        'active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'purchases')
                    ->withPivot('quantity', 'unit_price', 'total', 'created_at')
                    ->withTimestamps();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function isLowStock()
    {
        return $this->stock <= $this->min_stock;
    }

    public function getTopSupplierAttribute()
    {
        return \DB::table('suppliers')
                    ->join('purchases', 'suppliers.id', '=', 'purchases.supplier_id')
                    ->where('purchases.product_id', $this->id)
                    ->whereNull('suppliers.deleted_at')
                    ->select('suppliers.id', 'suppliers.name', \DB::raw('SUM(purchases.quantity) as total_quantity'))
                    ->groupBy('suppliers.id', 'suppliers.name')
                    ->orderBy('total_quantity', 'desc')
                    ->first();
    }
}
