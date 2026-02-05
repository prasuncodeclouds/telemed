<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicineCategory extends Model
{
  use SoftDeletes;

  protected $table = 'medicine_categories';
  protected $fillable = [
    'user_id',
    'name',
    'status'
  ];

  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }
  public function medicines()
  {
    return $this->hasMany(
      Medicine::class,
      'category_id',
      'id'
    );
  }
  // public function medicinePartner()
  // {
  //   return $this->belongsTo(
  //     User::class,
  //     'medicine_partner_id',
  //     'id'
  //   )->where('role', 'medicine_partner');
  // }
  
  /**
   * Category → Medicine Partner User
   */
  // public function medicinePartner()
  // {
  //   return $this->belongsTo(
  //     User::class,
  //     'medicine_partner_id',
  //     'id'
  //   )->where('role', 'medicine_partner');
  // }
}
