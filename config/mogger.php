<?php

declare(strict_types=1);

return [

    'quota' => [
        'free' => [
            'daily' => 1,
            'monthly' => 5,
            'priority' => 0,
        ],
        'ascendente' => [
            'daily' => 3,
            'monthly' => 20,
            'priority' => 10,
        ],
        'lendario' => [
            'daily' => 6,
            'monthly' => 50,
            'priority' => 20,
        ],
        'divino' => [
            'daily' => 20,
            'monthly' => 120,
            'priority' => 30,
        ],
    ],

    'presign' => [
        'put_ttl_seconds' => (int) env('MOGGER_PRESIGN_PUT_TTL', 900),
        'get_ttl_seconds' => (int) env('MOGGER_PRESIGN_GET_TTL', 900),
    ],

    /*
    |--------------------------------------------------------------------------
    | Video aura analysis
    |--------------------------------------------------------------------------
    |
    | ai_driver selects the AnalyzesAura implementation. Built-ins:
    | - stub: deterministic-ish local heuristic (default for local/tests)
    | - http: POST prepared video context to an external AI service and map
    |         the JSON response into tier/score/metrics
    |
    | Swap AI by changing MOGGER_AURA_AI_DRIVER (and http.url when using http).
    | Custom drivers can be added on AuraAiManager without touching the job.
    |
    */
    'analysis' => [
        'ai_driver' => (string) env('MOGGER_AURA_AI_DRIVER', 'stub'),
        'job_timeout' => (int) env('MOGGER_ANALYSIS_JOB_TIMEOUT', 120),
        'drivers' => [
            'stub' => [],
            'http' => [
                'url' => (string) env('MOGGER_AURA_AI_HTTP_URL', ''),
                'token' => (string) env('MOGGER_AURA_AI_HTTP_TOKEN', ''),
                'timeout' => (int) env('MOGGER_AURA_AI_HTTP_TIMEOUT', 90),
            ],
        ],
    ],

    'thumbnails' => [
        'sm' => 160,
        'md' => 480,
        'lg' => 1080,
    ],

    'expo_push' => [
        'url' => (string) env('EXPO_PUSH_URL', 'https://exp.host/--/api/v2/push/send'),
        'timeout' => (int) env('EXPO_PUSH_TIMEOUT', 10),
    ],

    'revenuecat' => [
        'webhook_secret' => (string) env('REVENUECAT_WEBHOOK_SECRET', ''),
        'entitlement_aliases' => [
            'ascendente' => ['Ascending', 'ascendente'],
            'lendario' => ['Legendary', 'lendario', 'lendário'],
            'divino' => ['Divino', 'divino'],
        ],
        'legacy_pro_entitlement' => 'Medidor_de_Aura Pro',
        'legacy_pro_maps_to' => 'lendario',
    ],

];
