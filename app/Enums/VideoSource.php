<?php

declare(strict_types=1);

namespace App\Enums;

enum VideoSource: string
{
    case Camera = 'camera';
    case Gallery = 'gallery';
}
