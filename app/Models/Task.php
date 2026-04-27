<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';
    protected $primaryKey = 'task_id';
    public $timestamps = false;

    protected $fillable = [
        'order_detail_id', 'assigned_to', 'task_type', 'start_date', 'end_date', 'status', 'notes'
    ];

    public function orderDetail()
    {
        return $this->belongsTo(OrderDetail::class, 'order_detail_id', 'detail_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to', 'user_id');
    }
}
