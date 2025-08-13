<?php
return [
    'starter' => [
        'name' => 'Starter',
        'price' => 29,
        'features' => [
            'basic_forecasting',
            'dashboard_access',
            'email_alerts',
        ],
        'limits' => [
            'products' => 1000,
            'forecast_days' => 30,
        ],
    ],

    'professional' => [
        'name' => 'Professional',
        'price' => 79,
        'features' => [
            'basic_forecasting',
            'advanced_analytics',
            'long_term_forecasts',
            'dashboard_access',
            'email_alerts',
            'slack_integration',
        ],
        'limits' => [
            'products' => -1, // unlimited
            'forecast_days' => 90,
        ],
    ],

    'enterprise' => [
        'name' => 'Enterprise',
        'price' => 199,
        'features' => [
            'basic_forecasting',
            'advanced_analytics',
            'long_term_forecasts',
            'custom_models',
            'api_access',
            'dashboard_access',
            'email_alerts',
            'slack_integration',
            'priority_support',
        ],
        'limits' => [
            'products' => -1,
            'forecast_days' => 365,
        ],
    ],
];
