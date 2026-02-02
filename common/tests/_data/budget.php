<?php

return [
    [
        'id' => 1,
        'owner_id' => 1,
        'category_id' => 1,
        'team_id' => null,
        'period_type' => 'monthly',
        'start_date' => '2025-01-01',
        'end_date' => '2025-01-31',
        'amount' => 1000,
        'created_at' => time(),
        'updated_at' => time(),
    ],
    [
        'id' => 2,
        'owner_id' => 1,
        'category_id' => 2,
        'team_id' => 5,
        'period_type' => 'annual',
        'start_date' => '2025-01-01',
        'end_date' => '2025-12-31',
        'amount' => 12000,
        'created_at' => time(),
        'updated_at' => time(),
    ],
];
