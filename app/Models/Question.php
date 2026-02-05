<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
  use HasFactory, SoftDeletes;

  protected $table = 'questions';

  protected $fillable = [
    'questionnaire_id',
    'question_text',
    'step_order',
    'status',
  ];

  protected $casts = [
    'questionnaire_id' => 'integer',
    'step_order' => 'integer',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'deleted_at' => 'datetime',
  ];

  /**
   * Get the questionnaire for the question.
   */
  public function questionnaire()
  {
    return $this->belongsTo(Questionnaire::class);
  }
  public function patientAnswers()
  {
    return $this->hasMany(PatientQuestionAnswer::class, 'question_id');
  }
}
