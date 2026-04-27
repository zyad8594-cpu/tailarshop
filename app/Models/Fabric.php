<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fabric extends Model
{
    use HasFactory;

    protected $table = 'fabrics';
    protected $primaryKey = 'fabric_id';
    public $timestamps = false;

    protected $fillable = [
        'fabric_name', 'color', 'price_per_meter', 'stock_quantity', 'supplier', 'reorder_level'
    ];
}
