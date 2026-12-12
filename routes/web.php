<?php

use Illuminate\Support\Facades\Route;

/* La page unique. app.js et styles.css sont servis depuis public/. */
Route::get('/', function () {
    return response()->file(public_path('gradin.html'));
});
