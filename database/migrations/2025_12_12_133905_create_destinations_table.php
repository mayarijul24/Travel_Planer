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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Destination name
            $table->string('image'); // Image path or URL
            $table->decimal('price', 10, 2); // Price
            $table->string('duration'); // Trip duration
            $table->string('link')->nullable(); // Link to more details
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};