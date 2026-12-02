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
			$size = filesize($file);
			header('Content-Type: ' . $mime);
			header('Accept-Ranges: bytes');

			if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
				$start  = (int)$m[1];
				$end    = $m[2] !== '' ? min((int)$m[2], $size - 1) : $size - 1;
				$length = max(0, $end - $start + 1);

				http_response_code(206);
				header("Content-Range: bytes {$start}-{$end}/{$size}");
				header('Content-Length: ' . $length);

				$fp = fopen($file, 'rb');
				if ($fp !== false) {
					fseek($fp, $start);
					$remaining = $length;
					while ($remaining > 0 && !feof($fp)) {
						$chunk = fread($fp, min(65536, $remaining));
						if ($chunk === false) {
							break;
						}
						echo $chunk;
						$remaining -= strlen($chunk);
					}
					fclose($fp);
				}
				exit;
			}

			header('Content-Length: ' . $size);
			readfile($file);
			exit;
		}
	}

	$config['roots'] = [
		'cache' => $localCache,
		'media' => $localMedia,
	];

	// Before Panel/API write requests on Windows OneDrive, clear any ReadOnly
	// attributes that OneDrive Cloud Files sync may have re-applied to content folders.
	$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
	if (in_array($method, ['POST', 'PATCH', 'PUT', 'DELETE'], true)) {
		$contentDir  = __DIR__ . DIRECTORY_SEPARATOR . 'content';
		$accountsDir = __DIR__ . DIRECTORY_SEPARATOR . 'site' . DIRECTORY_SEPARATOR . 'accounts';
		@exec(
			'attrib -R ' . escapeshellarg($contentDir) . ' /D'
			. ' & attrib -R ' . escapeshellarg($contentDir . DIRECTORY_SEPARATOR . '*') . ' /S /D'
			. ' & attrib -R ' . escapeshellarg($accountsDir) . ' /D'
		);
		clearstatcache();
	}
}

echo (new Kirby($config))->render();
