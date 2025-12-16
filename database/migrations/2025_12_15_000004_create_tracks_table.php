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
        Schema::create('tracks', function (Blueprint $table) {
            $table->foreignId('arrangement_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('instrument_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('track_name');
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['arrangement_id', 'instrument_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
