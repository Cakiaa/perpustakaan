<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->comment('Kode buku otomatis');
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('title');
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->year('publish_year')->nullable();
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->foreignId('shelf_id')->nullable()->constrained('shelves')->onDelete('set null');
            $table->integer('stock')->default(1);
            $table->integer('available_stock')->default(1);
            $table->string('cover')->nullable();
            $table->text('description')->nullable();
            $table->string('language', 50)->default('Indonesia');
            $table->integer('pages')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('barcode')->nullable()->unique();
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('rating_count')->default(0);
            $table->enum('status', ['available', 'unavailable', 'damaged', 'lost'])->default('available');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['title', 'author']);
            $table->index('category_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
