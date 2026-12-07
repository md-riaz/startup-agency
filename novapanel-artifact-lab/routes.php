<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response(
    trim(file_get_contents(base_path('release-marker.txt'))) . ':' .
    (session('novapanel_lab') === 'seeded' ? 'session-ok' : 'no-session'),
    200,
    ['Content-Type' => 'text/plain']
));

Route::get('/lab/session', function () {
    session(['novapanel_lab' => 'seeded']);
    return response('session-seeded', 200, ['Content-Type' => 'text/plain']);
});
