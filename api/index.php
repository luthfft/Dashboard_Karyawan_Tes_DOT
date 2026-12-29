<?php

// Suppress PHP 8.1 deprecation notices from Laravel 7 before headers are sent
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');

// Forward Vercel serverless requests to Laravel's front controller
require __DIR__ . '/../public/index.php';
