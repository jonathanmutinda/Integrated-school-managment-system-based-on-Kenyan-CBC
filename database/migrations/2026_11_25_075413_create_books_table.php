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

            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('book_categories')
                ->restrictOnDelete();

            $table->foreignId('author_id')
                ->constrained('authors')
                ->restrictOnDelete();

            $table->foreignId('publisher_id')
                ->nullable()
                ->constrained('publishers')
                ->nullOnDelete();

            $table->string('title');
            $table->string('isbn', 30)->nullable();
            $table->string('edition')->nullable();
            $table->string('language', 50)->default('English');
            $table->year('publication_year')->nullable();

            $table->unsignedInteger('total_copies')->default(1);
            $table->unsignedInteger('available_copies')->default(1);

            $table->string('shelf_location')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['school_id', 'isbn']);
            $table->index(['school_id', 'title']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
