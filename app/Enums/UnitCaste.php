<?php

namespace App\Enums;

enum UnitCaste: string
{
    case Lord = 'lord';
    case Hero = 'hero';
    case MeleeInfantry = 'melee_infantry';
    case MissileInfantry = 'missile_infantry';
    case MonstrousInfantry = 'monstrous_infantry';
    case MeleeCavalry = 'melee_cavalry';
    case MissileCavalry = 'missile_cavalry';
    case MonstrousCavalry = 'monstrous_cavalry';
    case Chariot = 'chariot';
    case WarBeast = 'war_beast';
    case Monster = 'monster';
    case WarMachine = 'warmachine';
    case Generic = 'generic';

    public function label(): string
    {
        return match ($this) {
            self::WarMachine => 'War Machine',
            self::WarBeast => 'War Beast',
            default => ucwords(str_replace('_', ' ', $this->value)),
        };
    }
}
