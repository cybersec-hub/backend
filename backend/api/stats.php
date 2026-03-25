<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/api.php';

// Requires ?team=TEAM_ID in the query string
$team_id = intval($_GET['team'] ?? 0);

if (!$team_id) {
    echo json_encode(['success' => false, 'error' => 'team parameter is required e.g. ?team=10']);
    exit;
}

$data = football_api('/teams/statistics', [
    'league' => WC_LEAGUE,
    'season' => WC_SEASON,
    'team'   => $team_id
]);

if (empty($data['response'])) {
    echo json_encode(['success' => false, 'error' => 'No stats found for this team']);
    exit;
}

$stats = $data['response'];
echo json_encode([
    'success' => true,
    'team'    => $stats['team']['name'],
    'logo'    => $stats['team']['logo'],
    'stats'   => [
        'played'    => $stats['fixtures']['played']['total'],
        'wins'      => $stats['fixtures']['wins']['total'],
        'draws'     => $stats['fixtures']['draws']['total'],
        'losses'    => $stats['fixtures']['loses']['total'],
        'goals_for' => $stats['goals']['for']['total']['total'],
        'goals_against' => $stats['goals']['against']['total']['total'],
    ]
]);
