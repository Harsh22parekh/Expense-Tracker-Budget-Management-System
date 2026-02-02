<?php

return [
    [
        'id' => 1,
        'owner_id' => 3,
        'team_id' => null, // personal budget
        'category_id' => 1,
        'amount' => 5000,
        'period_type' => 'monthly',
        'start_date' => '2025-01-01',
        'end_date' => '2025-01-31',
        'created_at' => time(),
        'updated_at' => time(),
    ],

    [
        'id' => 2,
        'owner_id' => 3,
        'team_id' => 1, // team budget
        'category_id' => 1,
        'amount' => 15000,
        'period_type' => 'monthly',
        'start_date' => '2025-01-01',
        'end_date' => '2025-01-31',
        'created_at' => time(),
        'updated_at' => time(),
    ],
];
