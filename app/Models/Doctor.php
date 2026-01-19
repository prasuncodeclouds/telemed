<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
  protected $table = 'doctors';

  protected $fillable = [
    'user_id',
    'degree',
    'specialization',
    'profile_photo'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
  public function medicinePartners()
  {
    return $this->belongsToMany(
      MedicinePartner::class,
      'doctor_medicine_partner'
    );
  }
  public function orders()
  {
    return $this->hasMany(Order::class);
  }
}
