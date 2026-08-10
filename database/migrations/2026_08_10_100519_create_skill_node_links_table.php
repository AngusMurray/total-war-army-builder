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
        Schema::create('skill_node_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('skill_nodes')->cascadeOnDelete();
            $table->foreignId('child_id')->constrained('skill_nodes')->cascadeOnDelete();
            $table->enum('requirement_type', ['any', 'all'])->default('any');
            // 'any' = only one of the child's required parents needs to be taken
            // 'all' = every listed parent must be taken first
            $table->unique(['parent_id', 'child_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_node_links');
    }
};
