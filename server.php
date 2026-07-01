<?php

$publicPath = getcwd();

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Resolve the real path for storage symlink so PHP's built-in server
// can serve files without a 403 Forbidden on symlinked directories.
if (str_starts_with($uri, '/storage/')) {
    $storagePath = dirname(__FILE__).'/storage/app/public'.substr($uri, strlen('/storage'));

    if (file_exists($storagePath) && is_file($storagePath)) {
        $ext = strtolower(pathinfo($storagePath, PATHINFO_EXTENSION));

        $mimeTypes = [
            'webp' => 'image/webp',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml',
            'pdf'  => 'application/pdf',
            'mp4'  => 'video/mp4',
            'webm' => 'video/webm',
            'css'  => 'text/css',
            'js'   => 'application/javascript',
        ];

        if (isset($mimeTypes[$ext])) {
            header('Content-Type: '.$mimeTypes[$ext]);
        }
        
        header('Content-Length: '.filesize($storagePath));
        readfile($storagePath);

        return true;
    }
}

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists($publicPath.$uri)) {
    return false;
}

$formattedDateTime = date('D M j H:i:s Y');

$requestMethod = $_SERVER['REQUEST_METHOD'];
$remoteAddress = $_SERVER['REMOTE_ADDR'].':'.$_SERVER['REMOTE_PORT'];

file_put_contents('php://stdout', "[$formattedDateTime] $remoteAddress [$requestMethod] URI: $uri\n");

require_once $publicPath.'/index.php';
