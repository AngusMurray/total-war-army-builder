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
        Schema::create('army_unit_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('army_unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_node_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('level')->default(1);
            $table->unique(['army_unit_id', 'skill_node_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('army_unit_skills');
    }
};
