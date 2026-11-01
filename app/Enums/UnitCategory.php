<?php

namespace App\Enums;

enum UnitCategory: string
{
    case MeleeInfantry = 'inf_melee';
    case MissileInfantry = 'inf_ranged';
    case Cavalry = 'cavalry';
    case WarBeast = 'war_beast';
    case WarMachine = 'war_machine';
    case Artillery = 'artillery';

    
    public function label(): string
    {
        return match ($this) {
            self::MeleeInfantry => 'Melee Infantry',
            self::MissileInfantry => 'Missile Infantry',
            self::Cavalry => 'Cavalry',
            self::WarBeast => 'War Beast',
            self::WarMachine => 'War Machine',
            self::Artillery => 'Siege Engine',
        };
    }
}
