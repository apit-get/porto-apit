<?php
// File cache avoids needing Redis for local development.
return ['default'=>env('CACHE_DRIVER','file'),'stores'=>['file'=>['driver'=>'file','path'=>storage_path('framework/cache/data')],'array'=>['driver'=>'array','serialize'=>false]],'prefix'=>env('CACHE_PREFIX','rental_console_cache')];
