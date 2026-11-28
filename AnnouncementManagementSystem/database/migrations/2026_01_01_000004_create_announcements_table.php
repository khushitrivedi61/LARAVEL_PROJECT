<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->longText('content');
            $table->date('publication_date');
            $table->dateTime('due_date')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();

            $table->index(['classroom_id', 'is_pinned', 'publication_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
