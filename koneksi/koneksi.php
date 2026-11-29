<?php
	/*
	 * Konfigurasi koneksi dibaca dari koneksi/config.php (tidak di-commit).
	 * Jika file tersebut belum ada, dipakai default lama (root tanpa password)
	 * agar lingkungan development tetap berjalan.
	 */
	$db_config = [
		'db_host' => 'localhost',
		'db_user' => 'root',
		'db_pass' => '',
		'db_name' => 'db_erapor',
	];

	if (file_exists(__DIR__ . '/config.php')) {
		$db_config = array_merge($db_config, (array) require __DIR__ . '/config.php');
	}

	$db_connect = mysqli_connect($db_config['db_host'], $db_config['db_user'], $db_config['db_pass'], $db_config['db_name']);
	unset($db_config);

	require_once __DIR__ . '/../includes/db.php';
	require_once __DIR__ . '/../includes/response.php';
	require_once __DIR__ . '/../includes/penilaian.php';
?>
