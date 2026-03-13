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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('restrict');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone_country_code')->nullable();
            $table->string('phone_number')->nullable();
            $table->boolean('status')->default(1);
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
        // parent id
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->constrained('companies')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
