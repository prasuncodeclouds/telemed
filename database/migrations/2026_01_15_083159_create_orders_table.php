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
    Schema::create('orders', function (Blueprint $table) {
      $table->id();
      //$table->timestamps();
      $table->unsignedBigInteger('patient_id');
      $table->unsignedBigInteger('doctor_id')->nullable();

      $table->decimal('total_amount', 10, 2);

      $table->enum('payment_status', ['pending', 'success', 'failed'])
        ->default('pending');

      $table->enum('order_status', [
        'pending',
        'approved',
        'shipped',
        'delivered'
      ])->default('pending');

      $table->string('vrio_order_id')->nullable();

      $table->timestamps();

      // Foreign Keys
      $table->foreign('patient_id')
        ->references('id')
        ->on('patients')
        ->onDelete('cascade');

      $table->foreign('doctor_id')
        ->references('id')
        ->on('doctors')
        ->onDelete('set null');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('orders');
  }
};
