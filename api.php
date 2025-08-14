<?php
/**
 * Weather API proxy with MySQL caching.
 * GET /api.php?city=Belgrade
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php'; // user creates from config.sample.php

if (!isset($_GET['city']) || trim($_GET['city']) === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing city parameter.']);
    exit;
}

$city = trim($_GET['city']);
$cityNorm = mb_strtolower($city);

// Make sure table exists (idempotent)
$pdo->exec("
CREATE TABLE IF NOT EXISTS weather_cache (
  id INT AUTO_INCREMENT PRIMARY KEY,
  city VARCHAR(120) NOT NULL,
  payload LONGTEXT NOT NULL,
  fetched_at DATETIME NOT NULL,
  INDEX idx_city (city),
  INDEX idx_time (fetched_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// Try cache
$stmt = $pdo->prepare("SELECT payload, fetched_at FROM weather_cache WHERE city = ? ORDER BY fetched_at DESC LIMIT 1");
$stmt->execute([$cityNorm]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$now = time();
$needsFetch = true;

if ($row) {
    $age = $now - strtotime($row['fetched_at']);
    if ($age < CACHE_TTL_SECONDS) {
        $needsFetch = false;
        echo $row['payload'];
        exit;
    }
}

// Fetch from OpenWeather (current + forecast)
$apiKey = OW_API_KEY;
$base = "https://api.openweathermap.org/data/2.5";

// We’ll request metric units
$urls = [
    'current'  => $base . "/weather?q=" . urlencode($city) . "&appid={$apiKey}&units=metric",
    'forecast' => $base . "/forecast?q=" . urlencode($city) . "&appid={$apiKey}&units=metric"
];

function http_get($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => true
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($err || $code >= 400) {
        return [null, $err ?: "HTTP {$code}"];
    }
    return [$resp, null];
}

list($currentJson, $err1)  = http_get($urls['current']);
list($forecastJson, $err2) = http_get($urls['forecast']);

if ($err1 || $err2) {
    // If we have old cache, return it rather than failing
    if ($row) {
        echo $row['payload'];
        exit;
    }
    http_response_code(502);
    echo json_encode(['error' => 'Failed to reach OpenWeather API.']);
    exit;
}

// Compose payload
$current  = json_decode($currentJson, true);
$forecast = json_decode($forecastJson, true);

$payload = json_encode([
    'cityRequested' => $city,
    'fetchedAt'     => gmdate('c'),
    'current'       => $current,
    'forecast'      => $forecast
], JSON_UNESCAPED_UNICODE);

// Save cache
$ins = $pdo->prepare("INSERT INTO weather_cache (city, payload, fetched_at) VALUES (?, ?, NOW())");
$ins->execute([$cityNorm, $payload]);

echo $payload;
