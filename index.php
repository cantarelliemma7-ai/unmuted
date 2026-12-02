<?php

require 'kirby/bootstrap.php';

$config = [];

// On Windows inside OneDrive, store Kirby runtime cache in the local temp folder
// so OneDrive Cloud Files sync does not apply ReadOnly attributes to new cache directories.
if (PHP_OS_FAMILY === 'Windows' && stripos(__DIR__, 'OneDrive') !== false) {
	$localCache = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'unmuted-kirby-cache';
	if (!is_dir($localCache)) {
		@mkdir($localCache, 0777, true);
	}
	$config['roots'] = [
		'cache' => $localCache,
	];
}

echo (new Kirby($config))->render();
