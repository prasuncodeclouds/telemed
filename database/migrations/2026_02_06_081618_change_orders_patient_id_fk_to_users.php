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
    Schema::table('orders', function (Blueprint $table) {
      // Drop FK from patients table
      $table->dropForeign('orders_patient_id_foreign');

      // Add FK to users table
      $table->foreign('patient_id')
        ->references('id')
        ->on('users')
        ->cascadeOnDelete();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('orders', function (Blueprint $table) {
      // Drop FK to users
      $table->dropForeign('orders_patient_id_foreign');

      // Restore FK to patients
      $table->foreign('patient_id')
        ->references('id')
        ->on('patients')
        ->cascadeOnDelete();
    });
  }
};
