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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['time', 'expense']);
            $table->foreignId('matter_id')->constrained('matters')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->text('description');
            $table->boolean('billable')->default(true);
            $table->decimal('hours', 8, 2)->nullable(); // For time entries
            $table->decimal('amount', 10, 2)->nullable(); // For expense entries
            $table->decimal('tax', 10, 2)->nullable(); // For expense entries
            $table->string('category')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
