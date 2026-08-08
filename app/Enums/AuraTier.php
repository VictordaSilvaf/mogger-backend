<?php

declare(strict_types=1);

namespace App\Enums;

enum AuraTier: string
{
    case Comum = 'comum';
    case Rara = 'rara';
    case Epica = 'epica';
    case Lendaria = 'lendaria';
    case Divina = 'divina';
    case Cosmica = 'cosmica';

    /**
     * @return list<self>
     */
    public static function rankOrder(): array
    {
        return [
            self::Comum,
            self::Rara,
            self::Epica,
            self::Lendaria,
            self::Divina,
            self::Cosmica,
        ];
    }

    public function rank(): int
    {
        $index = array_search($this, self::rankOrder(), true);

        return is_int($index) ? $index : 0;
    }
}
