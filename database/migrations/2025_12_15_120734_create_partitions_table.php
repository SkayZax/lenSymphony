<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partitions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 50);
            $table->string('composer', 50);
            $table->text('description')->nullable();
            $table->string('genre', 20);
            $table->string('file_musicxml');
            $table->string('file_pdf')->nullable();
            $table->integer('popularity')->default(0);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partitions');
    }
};
