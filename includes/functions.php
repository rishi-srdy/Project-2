<?php
session_start();

function init_game() {
    $_SESSION['player'] = [
        'name' => 'Adventurer',
        'position' => 0,
        'level' => 1,
        'xp' => 0,
        'gold' => 0,
        'last_roll' => null,
        'last_event' => '',
        'weather' => 'Sunny'
    ];
    $_SESSION['turn'] = 0;
}

function roll_dice() { return rand(1, 6); }

function update_weather() {
    $weathers = ['Sunny','Storm','Fog','Windy'];
    $_SESSION['player']['weather'] = $weathers[array_rand($weathers)];
}

function event_card() {
    $events = [
        ['type' => 'Storm',   'text' => 'A fierce storm slows your steps. (-1 tile)', 'effect' => function () { $_SESSION['player']['position'] = max(0, $_SESSION['player']['position'] - 1); }],
        ['type' => 'Treasure','text' => 'You discover a hidden coffer! (+10 gold)',   'effect' => function () { $_SESSION['player']['gold'] += 10; }],
        ['type' => 'Blessing','text' => 'Forest spirits favor you. (+5 XP)',          'effect' => function () { $_SESSION['player']['xp'] += 5; }],
        ['type' => 'Beast',   'text' => 'You slay a shadow-beast! (+2 XP, +1 level)', 'effect' => function () { $_SESSION['player']['xp'] += 2; $_SESSION['player']['level'] += 1; }],
    ];
    $chosen = $events[array_rand($events)];
    $_SESSION['player']['last_event'] = $chosen['text'];
    $fx = $chosen['effect']; $fx();
}

function level_up() {
    while ($_SESSION['player']['xp'] >= 20) {
        $_SESSION['player']['level']++;
        $_SESSION['player']['xp'] -= 20;
    }
}

function end_game() { session_destroy(); }
?>