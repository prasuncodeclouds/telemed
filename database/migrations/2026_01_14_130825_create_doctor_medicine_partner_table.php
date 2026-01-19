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
    Schema::create('doctor_medicine_partner', function (Blueprint $table) {
      // $table->id();
      // $table->timestamps();
      $table->unsignedBigInteger('doctor_id');
      $table->unsignedBigInteger('medicine_partner_id');

      // Composite Primary Key (recommended for pivot)
      $table->primary(['doctor_id', 'medicine_partner_id']);

      // Foreign Keys
      $table->foreign('doctor_id')
        ->references('id')
        ->on('doctors')
        ->onDelete('cascade');

      $table->foreign('medicine_partner_id')
        ->references('id')
        ->on('medicine_partners')
        ->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('doctor_medicine_partner');
  }
};
