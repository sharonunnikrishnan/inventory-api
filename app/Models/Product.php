<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','base_price'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
