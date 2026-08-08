<?php

declare(strict_types=1);

namespace App\Enums;

enum SubscriptionTier: string
{
    case Free = 'free';
    case Ascendente = 'ascendente';
    case Lendario = 'lendario';
    case Divino = 'divino';
}
