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
        Schema::create('clients', function (Blueprint $table) {
            $table->uuid('uuid')->primary();

            $table->string('name');
            $table->string('email')->unique();

            $table->string('avatar')->nullable(); // URL or path to avatar image

            $table->string('password')->nullable(); // Password for login
            $table->rememberToken(); // For "Remember Me"
            
            $table->string('phone')->nullable();
            $table->string('company_name')->nullable();
            $table->string('tax_number')->nullable();
            $table->string('currency_code', 3)->default('SAR');

            $table->enum('preferred_language', ['ar', 'en'])->default('ar');

            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->default('SA');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
