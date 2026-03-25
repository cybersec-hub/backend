<?php
define('API_KEY', 'YOUR_API_KEY_HERE'); // 🔑 Replace with your API-Football key
define('API_BASE', 'b8e7280cbdcd9c4877d7bb7991753bb6');
define('WC_LEAGUE', 1);
define('WC_SEASON', 2026);

function football_api($endpoint, $params = []) {
    $url = API_BASE . $endpoint;
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_HTTPHEADER     => [
            'x-apisports-key: ' . API_KEY,
            'Content-Type: application/json'
        ]
    ]);

    $response = curl_exec($ch);
    $error    = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['error' => $error];
    }

    return json_decode($response, true);
}
