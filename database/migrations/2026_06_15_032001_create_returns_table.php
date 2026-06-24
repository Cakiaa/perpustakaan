<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->string('return_number', 30)->unique();
            $table->foreignId('borrowing_id')->constrained('borrowings')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->date('return_date');
            $table->integer('late_days')->default(0);
            $table->decimal('fine_amount', 10, 2)->default(0);
            $table->enum('fine_status', ['unpaid', 'paid', 'waived'])->default('unpaid');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('borrowing_id');
            $table->index('return_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
