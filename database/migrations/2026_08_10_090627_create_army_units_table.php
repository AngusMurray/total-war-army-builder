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
        Schema::create('army_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('army_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained();
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_general')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('army_units');
    }
};
