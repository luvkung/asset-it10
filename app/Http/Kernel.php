<?php

protected $routeMiddleware = [
    'auth.custom' => \App\Http\Middleware\CheckAuth::class,
];