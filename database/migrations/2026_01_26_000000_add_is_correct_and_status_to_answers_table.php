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
    Schema::table('answers', function (Blueprint $table) {
      //$table->boolean('is_correct')->default(false)->after('answer_text');
      $table->enum('status', ['active', 'inactive'])->default('active')->after('mapped_medicine_id');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('answers', function (Blueprint $table) {
      //$table->dropColumn('is_correct');
      $table->dropColumn('status');
    });
  }
};
