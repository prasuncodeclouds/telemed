<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
  use SoftDeletes;
  protected $table = 'medicines';
  protected $fillable = [
    'medicine_partner_id',
    'category_id',
    'name',
    'dosage',
    'price',
    'status'
  ];

  public function medicinePartner()
  {
    return $this->belongsTo(MedicinePartner::class);
  }

  public function category()
  {
    return $this->belongsTo(
      MedicineCategory::class,
      'category_id',
      'id'
    );
  }
  public function orderItems()
  {
    return $this->hasMany(OrderItem::class);
  }
}
