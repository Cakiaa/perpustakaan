<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_number', 20)->unique()->comment('Nomor anggota otomatis');
            $table->string('nis', 20)->nullable()->unique();
            $table->string('nisn', 10)->nullable()->unique();
            $table->string('name');
            $table->string('class')->nullable();
            $table->string('major')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('photo')->nullable();
            $table->string('qr_code')->nullable();
            $table->date('registered_at');
            $table->date('expired_at')->nullable();
            $table->enum('status', ['active', 'inactive', 'graduated'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['name', 'nis']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
