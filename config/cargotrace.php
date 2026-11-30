<?php

return [
    /*
    |--------------------------------------------------------------------------
    | ETA & Delay Calculation Thresholds (in Hours)
    |--------------------------------------------------------------------------
    | Configurable thresholds per group assignment scenarios:
    | Example:
    | low_max: delay up to this hours is classified as LOW (e.g. 6)
    | medium_max: delay between low_max and medium_max is MEDIUM (e.g. 24)
    | Beyond medium_max is HIGH.
    */
    'delay_thresholds' => [
        'low_max' => env('CARGOTRACE_DELAY_LOW_MAX', 6),
        'medium_max' => env('CARGOTRACE_DELAY_MEDIUM_MAX', 24),
    ],

    /*
    | Group Scenario Preset
    */
    'group_scenario' => env('CARGOTRACE_GROUP_SCENARIO', 'Group A'),

    /*
    | Allowed Southeast Asian (ASEAN) Countries for Regional Compliance
    */
    'allowed_countries' => [
        'Indonesia',
        'Singapore',
        'Malaysia',
        'Thailand',
        'Vietnam',
        'Philippines',
        'Brunei',
        'Cambodia',
        'Laos',
        'Myanmar',
    ],
];
