<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/api.php';

$data = football_api('/fixtures', ['live' => 'all', 'league' => WC_LEAGUE]);

if (isset($data['error'])) {
    echo json_encode(['success' => false, 'error' => $data['error']]);
    exit;
}

$matches = [];
foreach (($data['response'] ?? []) as $match) {
    $matches[] = [
        'id'     => $match['fixture']['id'],
        'minute' => $match['fixture']['status']['elapsed'],
        'status' => $match['fixture']['status']['long'],
        'home'   => [
            'name'  => $match['teams']['home']['name'],
            'logo'  => $match['teams']['home']['logo'],
            'goals' => $match['goals']['home'] ?? 0
        ],
        'away'   => [
            'name'  => $match['teams']['away']['name'],
            'logo'  => $match['teams']['away']['logo'],
            'goals' => $match['goals']['away'] ?? 0
        ]
    ];
}

echo json_encode(['success' => true, 'count' => count($matches), 'matches' => $matches]);
