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
        Schema::create('skill_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_tree_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_category_id')->nullable()->constrained();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon_path')->nullable();
            $table->unsignedTinyInteger('tier')->default(1);
            $table->unsignedTinyInteger('points_cost')->default(1); // cost per level
            $table->unsignedTinyInteger('max_level')->default(1); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_nodes');
    }
};
