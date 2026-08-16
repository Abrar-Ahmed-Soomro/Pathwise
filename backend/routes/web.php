<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/{any}', function () {
    $index = public_path('index.html');

    if (! File::exists($index)) {
        abort(503, 'Frontend not built. See "Deployment" in ReadMe.md.');
    }

    return File::get($index);
})->where('any', '^(?!api(?:/|$)).*');
