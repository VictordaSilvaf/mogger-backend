<?php

declare(strict_types=1);

namespace App\Domain\Analysis\Contracts;

use App\Domain\Analysis\Data\AuraInference;
use App\Domain\Analysis\Data\PreparedVideoMedia;
use App\Models\VideoAnalysis;

interface AnalyzesAura
{
    public function analyze(VideoAnalysis $analysis, PreparedVideoMedia $media): AuraInference;
}
