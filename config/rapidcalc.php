<?php

return [
    'site_name' => 'CalculatorGrove',
    'site_url' => env('APP_URL', 'http://127.0.0.1:8000'),
    'calculators' => [
        'ratio-calculator' => [
            'title' => 'Ratio Calculator',
            'category' => 'math',
            'description' => 'Simplify ratios, compare proportions, and calculate equivalent ratios with clear step-by-step results.',
            'seo_title' => 'Ratio Calculator – Simplify Ratios & Find Equivalent Ratios | CalculatorGrove',
            'seo_description' => 'Free ratio calculator to simplify a:b ratios, find equivalent ratios and understand proportions with step-by-step explanations.',
            'engine' => 'ratio',
            'published' => true,
        ],
        // Additional calculators will be registered here after their formulas and tests are complete.
    ],
];
