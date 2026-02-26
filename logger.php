<?php

function get_client_ip() {
	$candidates = array(
		'HTTP_CF_CONNECTING_IP',
		'HTTP_TRUE_CLIENT_IP',
		'HTTP_X_REAL_IP',
		'HTTP_X_FORWARDED_FOR'
	);

	foreach ($candidates as $key) {
		if (!empty($_SERVER[$key])) {
			$value = $_SERVER[$key];
			if ($key === 'HTTP_X_FORWARDED_FOR') {
				$parts = explode(',', $value);
				$value = trim($parts[0]);
			}
			return $value;
		}
	}

	return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
}

function sanitize_log_value($value) {
	$value = (string)$value;
	$value = str_replace(array("\r", "\n", "\t"), ' ', $value);
	return trim($value);
}

function log_access($type, $data = array()) {
	$time = date('c');
	$ip = get_client_ip();
	$ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

	$fields = array(
		sanitize_log_value($time),
		sanitize_log_value($type),
		sanitize_log_value($ip),
		sanitize_log_value($ua)
	);

	if (isset($data['start']) || isset($data['destination'])) {
		$fields[] = sanitize_log_value(isset($data['start']) ? $data['start'] : '');
		$fields[] = sanitize_log_value(isset($data['destination']) ? $data['destination'] : '');
	}

	$line = implode("\t", $fields) . "\n";
	$logPath = __DIR__ . DIRECTORY_SEPARATOR . 'access_log.txt';
	@file_put_contents($logPath, $line, FILE_APPEND | LOCK_EX);
}
