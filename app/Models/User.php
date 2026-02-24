<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
  /** @use HasFactory<\Database\Factories\UserFactory> */
  use HasFactory, Notifiable;
  use SoftDeletes;

  /**
   * The attributes that are mass assignable.
   *
   * @var list<string>
   */
  protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'first_name',
    'last_name',
    'email',
    'phone',
    'password',
    'status',
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var list<string>
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'email_verified_at' => 'datetime',
      'password' => 'hashed',
    ];
  }
  public function doctor()
  {
    return $this->hasOne(Doctor::class);
  }
  public function medicinePartner()
  {
    return $this->hasOne(MedicinePartner::class, 'user_id', 'id');
  }
  public function patient()
  {
    return $this->hasOne(Patient::class);
  }
  /**
   * User → Medicine Categories (via medicine_partner)
   */
  // public function medicineCategories()
  // {
  //   return $this->hasMany(
  //     MedicineCategory::class,
  //     'medicine_partner_id',
  //     'id'
  //   );
  // }

  // public function medicineCategories()
  // {
  //   return $this->hasManyThrough(
  //     MedicineCategory::class,
  //     MedicinePartner::class,
  //     'user_id', // Foreign key on MedicinePartner table...
  //     'medicine_partner_id', // Foreign key on MedicineCategory table...
  //     'id', // Local key on User table...
  //     'id' // Local key on MedicinePartner table...
  //   );
  // }
  public function medicineCategories()
  {
    return $this->hasMany(MedicineCategory::class, 'user_id');
  }
  public function medicines()
  {
    return $this->hasMany(Medicine::class, 'medicine_partner_id');
  }
  public function questionAnswers()
  {
    return $this->hasMany(PatientQuestionAnswer::class, 'patient_id');
  }
  // Orders where user is PATIENT
  public function orders()
  {
    return $this->hasMany(Order::class, 'patient_id');
  }
  // Orders where user is DOCTOR
  public function doctorOrders()
  {
    return $this->hasMany(Order::class, 'doctor_id');
  }
}
