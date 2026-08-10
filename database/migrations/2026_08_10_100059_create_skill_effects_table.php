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
        Schema::create('skill_effects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_node_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('level')->default(1);
            $table->string('effect_key');
            $table->string('description'); 
            $table->decimal('value', 8, 2);
            $table->enum('scope', ['self', 'army', 'unit_type'])->default('self');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_effects');
    }
};
