<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Media Storage
    |--------------------------------------------------------------------------
    |
    | Where uploaded media (project galleries, profile image, generated CV) is
    | stored, and how long the temporary signed URLs handed to clients stay
    | valid. The disk is resolved from the environment so swapping local for a
    | cloud bucket is a config change, not a code change (api spec §5).
    |
    */

    'disk' => env('MEDIA_DISK', 'local'),

    'url_ttl' => (int) env('MEDIA_URL_TTL', 30),

];
