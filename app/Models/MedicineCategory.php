<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicineCategory extends Model
{
  use SoftDeletes;

  protected $table = 'medicine_categories';
  protected $fillable = [
    'medicine_partner_id',
    'name',
    'status'
  ];

  public function medicinePartner()
  {
    return $this->belongsTo(
      MedicinePartner::class,
      'medicine_partner_id',
      'id'
    );
  }
  public function medicines()
  {
    return $this->hasMany(
      Medicine::class,
      'category_id',
      'id'
    );
  }
}
