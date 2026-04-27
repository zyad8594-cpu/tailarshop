<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $table = 'order_details';
    protected $primaryKey = 'detail_id';
    public $timestamps = false;

    protected $fillable = [
        'order_id', 'garment_type_id', 'fabric_id', 'measurement_id', 'quantity', 
        'unit_price', 'total_price', 'special_requests', 'has_embroidery', 
        'embroidery_text', 'status', 'notes'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function garmentType()
    {
        return $this->belongsTo(GarmentType::class, 'garment_type_id', 'type_id');
    }

    public function fabric()
    {
        return $this->belongsTo(Fabric::class, 'fabric_id', 'fabric_id');
    }

    public function measurement()
    {
        return $this->belongsTo(Measurement::class, 'measurement_id', 'measurement_id');
    }
}
