<?php

declare(strict_types=1);

namespace App\Enums;

enum VideoAnalysisStatus: string
{
    case PendingUpload = 'pending_upload';
    case Queued = 'queued';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';
}
