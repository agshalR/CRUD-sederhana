<?php

use Illuminate\Support\Str;

require __DIR__ . '/vendor/autoload.php';

$s = Str::of('Budi')->trim();
var_dump($s);
var_dump("%{$s}%\n");
