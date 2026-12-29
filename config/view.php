<?php

$isVercel = (bool) env('VERCEL', false);

return [

    'paths' => [
        resource_path('views'),
    ],

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        $isVercel ? '/tmp/views' : storage_path('framework/views')
    ),

];
