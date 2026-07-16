<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'haber_sitesi';

if (!defined('SITE_BASE_URL')) {
	$projectRoot = str_replace('\\', '/', realpath(dirname(__DIR__)));
	$documentRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
	$baseUrl = '/haber_sitesi';
	if ($projectRoot && $documentRoot) {
		$pos = stripos($projectRoot, $documentRoot);
		if ($pos !== false) {
			$baseUrl = substr($projectRoot, $pos + strlen($documentRoot));
		}
	}
	define('SITE_BASE_URL', $baseUrl !== '' ? $baseUrl : '/haber_sitesi');
}

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
	die('Veritabanı bağlantı hatası: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
?>
