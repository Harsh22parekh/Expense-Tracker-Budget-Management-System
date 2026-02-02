<?php

return [
    [
        'id' => 1,
        'user_id' => 1,          // admin
        'category_id' => 1,      // Food
        'team_id' => null,       // personal
        'amount' => 500,
        'status' => 'paid',
        'date' => '2025-01-10',
        'created_at' => time(),
        'updated_at' => time(),
    ],
    [
        'id' => 2,
        'user_id' => 2,          // member
        'category_id' => 2,      // Travel
        'team_id' => 1,          // team expense
        'amount' => 1200,
        'status' => 'unpaid',
        'date' => '2025-01-11',
        'created_at' => time(),
        'updated_at' => time(),
    ],
];
