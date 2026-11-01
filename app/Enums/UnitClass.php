<?php


namespace App\Enums;

enum UnitClass: string
{
    case Command = 'com';
    case Elephant = 'elph';
    case Chariot = 'chariot';
    case ShockCavalry = 'cav_shk';
    case MeleeCavalry = 'cav_mel';
    case MissileCavalry = 'cav_mis';
    case PikeInfantry = 'inf_pik';
    case MeleeInfantry = 'inf_mel';
    case SpearInfantry = 'inf_spr';
    case MissileInfantry = 'inf_mis';
    case FieldArtillery = 'art_fld';
    case FixedArtillery = 'art_fix';
    case SiegeArtillery = 'art_siege';
    case Special = 'spcl';

    public function label(): string
    {
        return match ($this) {
            self::Command => 'Command',
            self::Elephant => 'Elephant',
            self::Chariot => 'Chariot',
            self::ShockCavalry => 'Shock Cavalry',
            self::MeleeCavalry => 'Melee Cavalry',
            self::MissileCavalry => 'Missile Cavalry',
            self::PikeInfantry => 'Pike Infantry',
            self::MeleeInfantry => 'Melee Infantry',
            self::SpearInfantry => 'Spear Infantry',
            self::MissileInfantry => 'Missile Infantry',
            self::FieldArtillery => 'Field Artillery',
            self::FixedArtillery => 'Fixed Artillery',
            self::SiegeArtillery => 'Siege Artillery',
            self::Special => 'Special',
        };
    }

    /** Matches the game's sort priority. */
    public function sortOrder(): int
    {
        return match ($this) {
            self::Command => 0,
            self::Elephant => 1,
            self::Chariot => 2,
            self::ShockCavalry => 3,
            self::MeleeCavalry => 4,
            self::MissileCavalry => 5,
            self::PikeInfantry => 6,
            self::MeleeInfantry => 7,
            self::SpearInfantry => 8,
            self::MissileInfantry => 9,
            self::FieldArtillery => 10,
            self::FixedArtillery => 11,
            self::SiegeArtillery => 12,
            self::Special => 13,
        };
    }
}
