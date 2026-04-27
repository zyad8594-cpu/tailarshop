<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricTransaction extends Model
{
    use HasFactory;

    protected $table = 'fabric_transactions';
    protected $primaryKey = 'transaction_id';
    public $timestamps = false;

    protected $fillable = [
        'fabric_id', 'order_detail_id', 'transaction_type', 'quantity', 
        'transaction_date', 'notes'
    ];

    public function fabric()
    {
        return $this->belongsTo(Fabric::class, 'fabric_id', 'fabric_id');
    }

    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class, 'order_detail_id', 'detail_id');
    }
}
