<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
  protected $table = 'orders';
  protected $fillable = [
    'patient_id',
    'doctor_id',
    'total_amount',
    'payment_status',
    'order_status',
    'vrio_order_id'
  ];

  public function patient()
  {
    return $this->belongsTo(User::class, 'patient_id');
  }

  // public function doctor()
  // {
  //   return $this->belongsTo(Doctor::class);
  // }
  public function doctor()
  {
    return $this->belongsTo(User::class, 'doctor_id');
  }
  public function items()
  {
    return $this->hasMany(OrderItem::class);
  }
}
