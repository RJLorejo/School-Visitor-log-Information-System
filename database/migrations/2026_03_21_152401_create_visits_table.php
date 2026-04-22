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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();

            $table->string('purpose');
            $table->string('person_to_visit');
            $table->string('department');

            // Tracking
            $table->date('date_of_visit');
            $table->timestamp('time_in')->nullable();
            $table->timestamp('time_out')->nullable();
            $table->integer('duration')->nullable();

            $table->enum('status', ['checked_in', 'checked_out'])->default('checked_in');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
