<?php
// Server-side proxy to avoid CORS issues
require_once __DIR__ . '/logger.php';
header('Content-Type: text/html; charset=UTF-8');

$start = isset($_GET['f']) ? $_GET['f'] : '';
$destination = isset($_GET['t']) ? $_GET['t'] : '';

log_access('proxy', array('start' => $start, 'destination' => $destination));

if (!$start || !$destination) {
	http_response_code(400);
	echo 'Missing parameters: f (start) and t (destination) are required';
	exit;
}

$url = 'https://www.idos.cz/vlakyautobusymhdvse/spojeni/vysledky/?f=' . 
	   urlencode($start) . '&t=' . urlencode($destination);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

http_response_code($httpCode);
echo $response;
