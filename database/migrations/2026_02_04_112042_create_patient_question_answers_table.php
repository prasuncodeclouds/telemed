<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('patient_question_answers', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('questionarie_id')->nullable();
      $table->string('questionarie')->nullable();

      $table->unsignedBigInteger('question_id')->nullable();
      $table->text('question')->nullable();

      $table->unsignedBigInteger('answers_id')->nullable();
      $table->text('answers')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('patient_question_answers');
  }
};
