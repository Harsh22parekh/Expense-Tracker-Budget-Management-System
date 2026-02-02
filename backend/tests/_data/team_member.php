<?php

return [
    [
        'id' => 1,
        'team_id' => 1,
        'user_id' => 2, // member
        'role' => 'member',
        'created_at' => time(),
        'updated_at' => time(),
    ],
    [
        'id' => 2,
        'team_id' => 1,
        'user_id' => 1, // admin
        'role' => 'owner',
        'created_at' => time(),
        'updated_at' => time(),
    ],
];
