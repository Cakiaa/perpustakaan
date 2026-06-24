<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_number', 30)->unique();
            $table->foreignId('member_id')->constrained('members')->onDelete('restrict');
            $table->foreignId('book_id')->constrained('books')->onDelete('restrict');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('reservation_date');
            $table->date('expired_date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled', 'borrowed'])->default('pending');
            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['member_id', 'status']);
            $table->index(['book_id', 'status']);
            $table->index('reservation_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
