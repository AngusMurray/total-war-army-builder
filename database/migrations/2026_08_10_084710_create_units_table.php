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
            $table->string('caste')->index();

            $table->string('unit_class')->nullable()->index();
            $table->string('unit_category')->nullable()->index();

            // Costs and caps (main_units)
            $table->unsignedTinyInteger('tier')->default(0);
            $table->unsignedInteger('recruitment_cost')->default(0);
            $table->unsignedInteger('upkeep_cost')->default(0);
            $table->integer('multiplayer_cost')->default(0); // signed: some units are negative in the game data
            $table->unsignedTinyInteger('multiplayer_cap')->default(0);
            $table->unsignedSmallInteger('num_men')->default(1);

            // Core stats (land_units)
            $table->unsignedSmallInteger('melee_attack')->default(0);
            $table->unsignedSmallInteger('melee_defence')->default(0);
            $table->unsignedSmallInteger('charge_bonus')->default(0);
            $table->unsignedSmallInteger('armour')->default(0);
            $table->unsignedSmallInteger('model_hitpoints')->default(0);
            $table->unsignedSmallInteger('accuracy')->default(0);
            $table->unsignedSmallInteger('ammo')->default(0);
            $table->unsignedSmallInteger('reload')->default(0);

            // Melee weapon (melee_weapons)
            $table->unsignedSmallInteger('melee_damage')->default(0);
            $table->unsignedSmallInteger('melee_ap_damage')->default(0);
            $table->unsignedSmallInteger('melee_bonus_vs_infantry')->default(0);
            $table->unsignedSmallInteger('melee_bonus_vs_large')->default(0);
            $table->decimal('melee_attack_interval', 4, 2)->default(0);
            $table->boolean('melee_is_magical')->default(false);

            // Missile weapon (projectiles): null for units with no missile weapon
            $table->unsignedSmallInteger('missile_damage')->nullable();
            $table->unsignedSmallInteger('missile_ap_damage')->nullable();
            $table->unsignedSmallInteger('missile_range')->nullable();
            $table->unsignedSmallInteger('missile_min_range')->nullable();
            $table->unsignedSmallInteger('missile_bonus_vs_infantry')->nullable();
            $table->unsignedSmallInteger('missile_bonus_vs_large')->nullable();
            $table->unsignedTinyInteger('missile_projectile_number')->nullable();
            $table->unsignedTinyInteger('missile_shots_per_volley')->nullable();
            $table->decimal('missile_reload_time', 5, 2)->nullable();
            $table->boolean('missile_is_magical')->nullable();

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