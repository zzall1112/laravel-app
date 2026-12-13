<?php

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$projectBase = $scriptDirectory === '/' || $scriptDirectory === '.'
    ? ''
    : rtrim($scriptDirectory, '/');

define('EVOTING_PUBLIC_URL', $projectBase . '/public');

require __DIR__ . '/public/index.php';
