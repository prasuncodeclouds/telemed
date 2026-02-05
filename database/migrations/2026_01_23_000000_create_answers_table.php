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
    Schema::create('answers', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('question_id');
      $table->string('answer_text');
      //$table->boolean('is_correct')->default(false);
      $table->unsignedBigInteger('mapped_medicine_id')->nullable();
      $table->enum('status', ['active', 'inactive'])->default('active');
      $table->timestamps();
      $table->softDeletes();

      // Foreign keys
      $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');
      $table->foreign('mapped_medicine_id')->references('id')->on('medicines')->onDelete('set null');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('answers');
  }
};
