<?php
// Monday through Sunday, matching the weekly plans in plans.php.
$cardio = ['walking', 'stationary-bike'];
$mobility = ['overhead-triceps-stretch', 'standing-adductor-stretch', 'standing-calf-stretch'];
$sessions = [
    'beginner' => [
        ['box-squat', 'wall-push-ups', 'banded-standing-row'],
        $cardio,
        ['standing-calf-stretch'],
        ['step-ups', 'wall-push-ups', 'glute-bridge'],
        $cardio,
        $mobility,
        []
    ],
    'intermediate' => [
        ['db-bench-press', 'seated-cable-row', 'dumbbell-shoulder-press'],
        ['db-goblet-squat', 'leg-press', 'glute-bridge'],
        ['walking', ...$mobility],
        ['push-up', 'lat-pulldown', 'single-arm-db-row'],
        ['step-ups', 'seated-leg-curl', 'standing-calf-raise'],
        $cardio,
        []
    ],
    'advanced' => [
        ['bench-press', 'dumbbell-shoulder-press', 'tricep-pushdown'],
        ['seated-cable-row', 'lat-pulldown', 'bicep-curl'],
        ['squat', 'seated-leg-curl', 'standing-calf-raise'],
        ['walking', ...$mobility],
        ['incline-db-press', 'seated-cable-row', 'face-pull'],
        ['leg-press', 'reverse-lunge', 'glute-bridge'],
        []
    ]
];

$choose = 'Choose one activity for the full session.';
$optional = 'Optional recovery. Pick a comfortable activity or take the day off.';
$guidance = [
    'beginner' => [
        0 => 'Use a stable chair or bench for squats and a light band for rows.',
        1 => $choose,
        2 => $optional,
        4 => $choose,
        5 => 'Spend 10–15 minutes total on mobility. Alternate sides and take breaks.'
    ],
    'intermediate' => [
        2 => 'Walk first, then spend the remaining time on mobility. Aim for 20–30 minutes total.',
        5 => $choose
    ],
    'advanced' => [3 => $optional]
];
// Only override the shared volume when a session needs a time split.
$stretch = '20–30 sec per side, repeat as comfortable';
$targets = [
    'beginner' => [2 => [$stretch], 5 => array_fill(0, 3, $stretch)],
    'intermediate' => [2 => ['15–20 min', $stretch, $stretch, $stretch]],
    'advanced' => [3 => ['5–10 min if comfortable', $stretch, $stretch, $stretch]]
];
