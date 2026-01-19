<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicinePartner extends Model
{
  protected $table = 'medicine_partners';

  protected $fillable = [
    'user_id',
    'provider_name',
    'logo'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
  public function doctors()
  {
    return $this->belongsToMany(
      Doctor::class,
      'doctor_medicine_partner'
    );
  }
  public function medicineCategories()
  {
    return $this->hasMany(
      MedicineCategory::class,
      'medicine_partner_id',
      'id'
    );
  }
}
