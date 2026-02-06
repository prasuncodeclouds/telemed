<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientQuestionAnswer extends Model
{
  use HasFactory;

  protected $table = 'patient_question_answers';

  protected $fillable = [
    'patient_id',
    'gender',
    'age',
    'weight',
    'height',
    'questionarie_id',
    'questionarie',
    'question_id',
    'question',
    'answers_id',
    'answers',
  ];

  /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

  // Patient (User with role = patient)
  public function patient()
  {
    return $this->belongsTo(User::class, 'patient_id');
  }

  // Questionnaire
  public function questionnaire()
  {
    return $this->belongsTo(Questionnaire::class, 'questionarie_id');
  }

  // Question
  public function question()
  {
    return $this->belongsTo(Question::class, 'question_id');
  }

  // Answer
  public function answer()
  {
    return $this->belongsTo(Answer::class, 'answers_id');
  }
}
