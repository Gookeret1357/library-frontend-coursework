<?php
/*
 * Router script for PHP's built-in web server (`php -S`).
 *
 * Why this file exists:
 * The project lives under a folder with Cyrillic characters (…\купрсовая\бэк).
 * PHP's built-in server can't open its default router when the path is non-ASCII,
 * so `php artisan serve` fails. We launch the server with THIS router referenced
 * by the folder's short (8.3, ASCII) path instead — see run.ps1.
 *
 * Because run.ps1 passes the short path, __DIR__ here is ASCII, so every
 * `require` below also uses ASCII paths and loads correctly.
 */

$public = __DIR__ . DIRECTORY_SEPARATOR . 'public';

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve real files (built CSS/JS, images) straight from /public.
if ($uri !== '/' && file_exists($public . $uri)) {
    return false;
}

// Route everything else through Laravel's front controller.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $public . DIRECTORY_SEPARATOR . 'index.php';
require $public . DIRECTORY_SEPARATOR . 'index.php';
