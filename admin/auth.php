<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/flash.php';

if (empty($_SESSION['admin'])) {
	header('Location: ' . SITE_BASE_URL . '/admin/login.php');
	exit;
}