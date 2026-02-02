<?php
return [
    [
        'id' => 1,
        'name' => 'My Team',
        'description' => 'Main team',
        'owner_id' => 3,
        'created_at' => time(),
        'updated_at' => time(),
    ],
    [
        'id' => 2,
        'name' => 'Other Team',
        'description' => 'Should not show',
        'owner_id' => 1, // different owner
        'created_at' => time(),
        'updated_at' => time(),
    ],
];
