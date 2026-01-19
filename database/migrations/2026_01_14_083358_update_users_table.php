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
    Schema::table('users', function (Blueprint $table) {
      $table->enum('role', [
        'admin',
        'doctor',
        'medicine_partner',
        'patient'
      ])->after('id');

      $table->string('first_name')->after('role');
      $table->string('last_name')->after('first_name');

      // email already exists & unique in default table
      // $table->string('email')->unique();

      $table->string('phone')->after('email');

      // password already exists
      // $table->string('password');

      $table->enum('status', ['active', 'inactive'])
        ->default('active')
        ->after('password');

      $table->softDeletes(); // adds deleted_at
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('users', function (Blueprint $table) {
      $table->dropColumn([
        'role',
        'first_name',
        'last_name',
        'phone',
        'status'
      ]);

      $table->dropSoftDeletes();
    });
  }
};
