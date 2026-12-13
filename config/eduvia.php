<?php

return [
    'admin' => [
        'name' => env('EDUVIA_ADMIN_NAME'),
        'email' => env('EDUVIA_ADMIN_EMAIL'),
        'password' => env('EDUVIA_ADMIN_PASSWORD'),
    ],
    'h5p_embed_hosts' => array_values(array_filter(array_map(
        'strtolower',
        array_map('trim', explode(',', env('EDUVIA_H5P_EMBED_HOSTS', 'lumi.education,h5p.org,h5p.com'))),
    ))),
];