<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Contracts;

use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Models\VideoAnalysis;

interface PreparesVideoForAnalysis
{
    public function __invoke(VideoAnalysis $analysis): PreparedVideoMedia;
}
