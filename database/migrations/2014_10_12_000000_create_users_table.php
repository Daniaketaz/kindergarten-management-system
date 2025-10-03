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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string("user_name")->nullable();
            $table->string("password")->nullable();
            $table->string('first_name')->nullable();
            $table->string("last_name")->nullable();
            $table ->date("birthdate")->default('2024-06-11')->nullable();
            $table->integer("mobile")->nullable();
            $table->string("address")->nullable()->nullable();
            $table->string("email")->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('role_id')->constrained('roles')->nullable();
            $table->text('fcm_token')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
