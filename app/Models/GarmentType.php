<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GarmentType extends Model
{
    use HasFactory;

    protected $table = 'garment_types';
    protected $primaryKey = 'type_id';
    public $timestamps = false;

    protected $fillable = [
        'type_name', 'base_price', 'estimated_days', 'description'
    ];
}
