<?php

	require( __DIR__ . './../vendor/autoload.php' );
	$dotenv = Dotenv\Dotenv::createImmutable( __DIR__ . '/../../' );
	$dotenv->load();

	// URL path where this repo is served: / in production (site root), /vqz/ in the local Docker setup.
	// Derived from the repo location inside the document root; APP_BASE_PATH in .env overrides it.
	function vqzBasePath()
	{
		if (!empty($_ENV['APP_BASE_PATH'])) {
			return '/' . trim($_ENV['APP_BASE_PATH'], '/') . '/';
		}

		$docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
		$appRoot = realpath(__DIR__ . '/..');

		if ($docRoot && $appRoot && strpos($appRoot, $docRoot) === 0) {
			$relative = trim(str_replace('\\', '/', substr($appRoot, strlen($docRoot))), '/');
			return $relative === '' ? '/' : '/' . $relative . '/';
		}

		return '/';
	}

	define('BASE', (!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . vqzBasePath() );

	require_once __DIR__ . '/form-messages.php';
	require_once __DIR__ . '/form-properties.php';

?>