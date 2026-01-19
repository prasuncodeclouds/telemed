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
    Schema::create('medicine_categories', function (Blueprint $table) {
      $table->id();
      //$table->timestamps();
      $table->unsignedBigInteger('medicine_partner_id');

      $table->string('name');

      $table->enum('status', ['active', 'inactive'])
        ->default('active');

      $table->timestamps();

      $table->softDeletes(); // deleted_at

      // Foreign key constraint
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
    Schema::dropIfExists('medicine_categories');
  }
};
