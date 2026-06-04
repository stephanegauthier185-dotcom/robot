<?php
header('Content-Type: application/json');

// API Key provided by the user
$apiKey = 'd3masdhr01qkjssf391gd3masdhr01qkjssf3920';

// Get parameters from the client-side request
$symbol = $_GET['symbol'] ?? 'EURUSD';
$interval = $_GET['interval'] ?? '15min';

// --- Parameter Transformation for Finnhub ---

// 1. Symbol format (e.g., EURUSD -> OANDA:EUR_USD)
$finnhubSymbol = 'OANDA:' . substr($symbol, 0, 3) . '_' . substr($symbol, 3, 3);

// 2. Resolution format (e.g., 15min -> 15)
$resolutionMap = [
    '5min' => '5',
    '15min' => '15',
    '1h' => '60',
    '4h' => 'D' // Finnhub uses 'D' for daily, a common substitute for 4H
];
$finnhubResolution = $resolutionMap[$interval] ?? '15';

// 3. Date range (e.g., last 5 days for daily, last 24 hours for intraday)
$to = time();
if ($finnhubResolution === 'D') {
    $from = $to - (60 * 24 * 60 * 60); // 60 days
} else {
    $from = $to - (3 * 24 * 60 * 60); // 3 days
}

// Construct Finnhub API URL
$apiUrl = sprintf(
    'https://finnhub.io/api/v1/forex/candle?symbol=%s&resolution=%s&from=%d&to=%d&token=%s',
    $finnhubSymbol,
    $finnhubResolution,
    $from,
    $to,
    $apiKey
);

// Use cURL to fetch the data
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $httpcode != 200) {
    echo json_encode(['error' => 'Failed to fetch data from Finnhub API.', 'code' => $httpcode]);
    exit;
}

// --- Data Formatting for Lightweight Charts ---
$data = json_decode($response, true);

// Check for API errors or invalid data (Finnhub returns 'no_data' in 's' field)
if ($data['s'] === 'no_data') {
    echo json_encode([]); // Return empty array if no data
    exit;
}

if ($data['s'] !== 'ok') {
    echo json_encode(['error' => 'Invalid data received from Finnhub API.', 'api_response' => $data]);
    exit;
}

$chartData = [];
$count = count($data['t']);

for ($i = 0; $i < $count; $i++) {
    $chartData[] = [
        'time' => $data['t'][$i],
        'open' => $data['o'][$i],
        'high' => $data['h'][$i],
        'low' => $data['l'][$i],
        'close' => $data['c'][$i]
    ];
}

echo json_encode($chartData);
?>