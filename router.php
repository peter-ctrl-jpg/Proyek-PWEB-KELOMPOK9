<?php

// Router untuk server bawaan PHP di Wasmer.
// File yang benar-benar ada di folder public (CSS, JS, gambar) disajikan apa adanya.
// Semua alamat lain, termasuk yang berakhiran .pdf, diteruskan ke Laravel.

$publicPath = __DIR__.'/public';
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

if ($uri !== '/' && is_file($publicPath.$uri) && ! str_ends_with($uri, '.php')) {
    return false;
}

require_once $publicPath.'/index.php';
