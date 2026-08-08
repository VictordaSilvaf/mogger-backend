<?php

declare(strict_types=1);

namespace App\Enums;

enum AuraTier: string
{
    case Comum = 'comum';
    case Rara = 'rara';
    case Epica = 'epica';
    case Lendaria = 'lendaria';
    case Cosmica = 'cosmica';
}
