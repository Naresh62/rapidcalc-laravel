<?php
return [
    // A local storage flag controls the preview. Never change live ad settings/DB.
    // Existing ad-manager tests retain normal live-ad behavior by default.
    'enabled' => env('APP_ENV', 'production') !== 'testing' && is_file(storage_path('app/rapidcalc-demo-ads189.enabled')),
];
