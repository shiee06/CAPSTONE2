<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	return ['status' => 'ok'];
});

Route::get('/csrf-cookie', function () {
	return response()->noContent()->withCookie(cookie()->forever('XSRF-TOKEN', csrf_token()));
});
