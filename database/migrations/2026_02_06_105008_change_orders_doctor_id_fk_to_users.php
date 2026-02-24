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
      // Drop old FK (doctor_id → doctors)
      $table->dropForeign(['doctor_id']);

      // Add new FK (doctor_id → users)
      $table->foreign('doctor_id')
        ->references('id')
        ->on('users')
        ->nullOnDelete(); // same behavior as before
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('orders', function (Blueprint $table) {
      // Drop FK to users
      $table->dropForeign(['doctor_id']);

      // Restore FK to doctors
      $table->foreign('doctor_id')
        ->references('id')
        ->on('doctors')
        ->nullOnDelete();
    });
  }
};
