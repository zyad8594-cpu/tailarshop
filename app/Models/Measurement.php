<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Measurement extends Model
{
    use HasFactory;

    protected $table = 'measurements';
    protected $primaryKey = 'measurement_id';
    public $timestamps = false;

    protected $fillable = [
        'customer_id', 'garment_type_id', 'measurement_date', 'chest', 'waist', 
        'hips', 'shoulder_width', 'arm_length', 'total_length', 'neck', 
        'sleeve_opening', 'custom_measurements', 'notes'
    ];

    protected $casts = [
        'custom_measurements' => 'array',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function garmentType()
    {
        return $this->belongsTo(GarmentType::class, 'garment_type_id', 'type_id');
    }
}
