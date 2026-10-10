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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('unit_type', ['unit', 'hero', 'lord'])->default('unit');

            $table->foreignId('unit_class_id')->nullable()->constrained();
            $table->foreignId('unit_category_id')->nullable()->constrained();

            $table->unsignedTinyInteger('tier')->default(1);
            $table->unsignedInteger('recruitment_cost')->default(0);
            $table->unsignedInteger('upkeep_cost')->default(0);
            $table->unsignedSmallInteger('num_men')->default(1);

            $table->unsignedSmallInteger('melee_attack')->default(0);
            $table->unsignedSmallInteger('melee_defence')->default(0);
            $table->unsignedSmallInteger('charge_bonus')->default(0);
            $table->unsignedSmallInteger('missile_attack')->default(0);
            $table->unsignedSmallInteger('armour')->default(0);
            $table->unsignedSmallInteger('model_hitpoints')->default(0);

            $table->boolean('is_monstrous')->default(false);
            $table->boolean('can_fly')->default(false);
            $table->string('icon_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
