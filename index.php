<?php

require 'kirby/bootstrap.php';

$config = [];

// On Windows inside OneDrive, store Kirby's generated cache and media folders
// in the local temp directory so OneDrive Cloud Files sync does not re-apply
// ReadOnly attributes to newly created subdirectories.
if (PHP_OS_FAMILY === 'Windows' && stripos(__DIR__, 'OneDrive') !== false) {
	$localTmp   = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'unmuted-kirby';
	$localCache = $localTmp . DIRECTORY_SEPARATOR . 'cache';
	$localMedia = $localTmp . DIRECTORY_SEPARATOR . 'media';

	foreach ([$localCache, $localMedia] as $dir) {
		if (!is_dir($dir)) {
			@mkdir($dir, 0777, true);
		}
	}

	// Serve already-generated media files (Panel assets, logos, thumbnails) from $localMedia
	$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
	if (str_starts_with($reqPath, '/media/')) {
		$rel  = urldecode(substr($reqPath, strlen('/media/')));
		$base = realpath($localMedia);
		$file = $base !== false
			? realpath($base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel))
			: false;

		if (
			$file !== false &&
			$base !== false &&
			str_starts_with($file, $base . DIRECTORY_SEPARATOR) &&
			is_file($file)
		) {
			$mime = \Kirby\Filesystem\Mime::type($file) ?: 'application/octet-stream';
			header('Content-Type: ' . $mime);
			header('Content-Length: ' . filesize($file));
			readfile($file);
			exit;
		}
	}

	$config['roots'] = [
		'cache' => $localCache,
		'media' => $localMedia,
	];
}

echo (new Kirby($config))->render();
