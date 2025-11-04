<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'sku', 'description', 'price'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function transfers()
    {
        return $this->hasMany(StockTransfer::class);
    }
}
