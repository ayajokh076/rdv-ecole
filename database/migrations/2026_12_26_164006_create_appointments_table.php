<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('professor_id')
                ->nullable()
                ->constrained('professors')
                ->nullOnDelete();

            $table->foreignId('administrative_service_id')
                ->nullable()
                ->constrained('administrative_services')
                ->nullOnDelete();

            $table->foreignId('room_id')
                ->nullable()
                ->constrained('rooms')
                ->nullOnDelete();

            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->string('subject');
            $table->text('description')->nullable();

            $table->enum('status', [
                'Pending',
                'Accepted',
                'Refused',
                'Cancelled',
                'Completed'
            ])->default('Pending');

            $table->text('professor_note')->nullable();

            $table->timestamps();

            $table->index(['appointment_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
