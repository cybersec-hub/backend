<?php
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/api.php';

$data = football_api('/standings', [
    'league' => WC_LEAGUE,
    'season' => WC_SEASON
]);

if (empty($data['response'])) {
    echo json_encode(['success' => false, 'error' => 'No standings available yet']);
    exit;
}

$groups   = $data['response'][0]['league']['standings'];
$standing = [];

foreach ($groups as $group) {
    $groupName = $group[0]['group'];
    $teams     = [];
    foreach ($group as $entry) {
        $teams[] = [
            'rank'   => $entry['rank'],
            'team'   => $entry['team']['name'],
            'logo'   => $entry['team']['logo'],
            'points' => $entry['points'],
            'played' => $entry['all']['played'],
            'won'    => $entry['all']['win'],
            'drawn'  => $entry['all']['draw'],
            'lost'   => $entry['all']['lose'],
            'gf'     => $entry['all']['goals']['for'],
            'ga'     => $entry['all']['goals']['against'],
            'gd'     => $entry['goalsDiff']
        ];
    }
    $standing[] = ['group' => $groupName, 'teams' => $teams];
}

echo json_encode(['success' => true, 'standings' => $standing]);
