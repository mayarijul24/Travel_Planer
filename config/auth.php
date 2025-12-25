<?php


return [

'guards' => [
    'agent' => [
        'driver' => 'session',
        'provider' => 'agents',
    ],
],

'providers' => [
    'agents' => [
        'driver' => 'eloquent',
        'model' => App\Models\Agent::class,
    ],
],

];
