<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
  protected $table = 'patients';
  protected $fillable = [
    'user_id',
    'address',
    'city',
    'state',
    'country',
    'zip'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
  public function orders()
  {
    return $this->hasMany(Order::class);
  }
}
