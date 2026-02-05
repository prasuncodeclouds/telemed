<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Answer extends Model
{
  use HasFactory, SoftDeletes;

  protected $table = 'answers';

  protected $fillable = [
    'question_id',
    'answer_text',
    //'is_correct',
    'mapped_medicine_id',
    'status',
  ];

  protected $casts = [
    'question_id' => 'integer',
    //'is_correct' => 'boolean',
    'mapped_medicine_id' => 'integer',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'deleted_at' => 'datetime',
  ];

  /**
   * Get the question for the answer.
   */
  public function question()
  {
    return $this->belongsTo(Question::class);
  }

  /**
   * Get the mapped medicine for the answer.
   */
  public function mappedMedicine()
  {
    return $this->belongsTo(Medicine::class, 'mapped_medicine_id');
  }
  public function patientAnswers()
  {
    return $this->hasMany(PatientQuestionAnswer::class, 'answers_id');
  }
}
