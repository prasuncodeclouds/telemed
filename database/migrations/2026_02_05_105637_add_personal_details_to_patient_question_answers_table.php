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
    Schema::table('patient_question_answers', function (Blueprint $table) {
      $table->enum('gender', ['male', 'female'])->nullable()->after('patient_id');
      $table->unsignedTinyInteger('age')->nullable()->after('gender');
      $table->decimal('weight', 5, 2)->nullable()->after('age');   // e.g. 70.50
      $table->decimal('height', 5, 2)->nullable()->after('weight'); // e.g. 170.00
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('patient_question_answers', function (Blueprint $table) {
      $table->dropColumn(['gender', 'age', 'weight', 'height']);
    });
  }
};
