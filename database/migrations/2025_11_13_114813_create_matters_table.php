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
        Schema::create('matters', function (Blueprint $table) {
            $table->id();
            $table->string('matter_number')->unique();
            $table->string('title');
            $table->string('practice_area')->nullable();
            $table->string('stage')->nullable();
            $table->enum('status', ['open', 'closed', 'on_hold'])->default('open');
            $table->foreignId('client_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('responsible_lawyer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('description')->nullable();
            $table->date('opened_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matters');
    }
};
