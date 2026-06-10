<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $name = "YA.A.SH";
    return view('welcome',['dynamicName' => $name]);
});