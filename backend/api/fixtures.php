<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/api.php';

// Optional: filter by status via query param e.g. ?status=NS (Not Started)
$params = [
    'league' => WC_LEAGUE,
    'season' => WC_SEASON
];

if (!empty($_GET['status'])) {
    $params['status'] = $_GET['status'];
}

$data     = football_api('/fixtures', $params);
$fixtures = [];

foreach (($data['response'] ?? []) as $match) {
    $fixtures[] = [
        'id'     => $match['fixture']['id'],
        'date'   => $match['fixture']['date'],
        'venue'  => $match['fixture']['venue']['name'] ?? 'TBD',
        'city'   => $match['fixture']['venue']['city'] ?? 'TBD',
        'status' => $match['fixture']['status']['long'],
        'home'   => [
            'name'  => $match['teams']['home']['name'],
            'logo'  => $match['teams']['home']['logo'],
            'goals' => $match['goals']['home']
        ],
        'away'   => [
            'name'  => $match['teams']['away']['name'],
            'logo'  => $match['teams']['away']['logo'],
            'goals' => $match['goals']['away']
        ]
    ];
}

echo json_encode(['success' => true, 'count' => count($fixtures), 'fixtures' => $fixtures]);
