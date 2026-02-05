<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Questionnaire extends Model
{
  use HasFactory, SoftDeletes;

  protected $table = 'questionnaires';

  protected $fillable = [
    'title',
    'status',
  ];

  protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'deleted_at' => 'datetime',
  ];

  /**
   * Get the questions for the questionnaire.
   */
  public function questions()
  {
    return $this->hasMany(Question::class);
  }
  public function patientAnswers()
  {
    return $this->hasMany(PatientQuestionAnswer::class, 'questionarie_id');
  }
}
