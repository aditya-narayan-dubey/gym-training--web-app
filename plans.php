<?php
// Simple lookup arrays used to generate the select fields and results.
$bodyTypes = [
    'lean' => 'Lean build',
    'medium' => 'Medium build',
    'broad' => 'Broad build',
    'unsure' => 'Not sure'
];
$sexOptions = ['male' => 'Male', 'female' => 'Female'];
$activityLevels = [
    'low' => 'Mostly sitting',
    'light' => 'Lightly active',
    'moderate' => 'Active most days',
    'high' => 'Very active'
];
$activityFactors = ['low' => 1.3, 'light' => 1.5, 'moderate' => 1.75, 'high' => 2.0];
$levels = ['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'];
$preferences = [
    'vegetarian' => 'Vegetarian',
    'mixed' => 'Egg / non-vegetarian',
    'vegan' => 'Vegan'
];

function calculate_calories($age, $sex, $height, $weight, $factor) {
    // Mifflin-St Jeor: resting energy estimate multiplied by activity factor.
    $resting = 10 * $weight + 6.25 * $height - 5 * $age + ($sex === 'male' ? 5 : -161);
    return (int) (round(($resting * $factor) / 50) * 50);
}

$mealPlans = [
    'vegetarian' => [
        ['Breakfast', 'Poha with peanuts, curd and a fruit'],
        ['Lunch', 'Roti or rice, dal, seasonal sabzi and curd'],
        ['Snack', 'Roasted chana, fruit or a handful of nuts'],
        ['Dinner', 'Paneer or dal, roti and vegetables']
    ],
    'mixed' => [
        ['Breakfast', 'Eggs, whole-grain toast and a fruit'],
        ['Lunch', 'Rice or roti, chicken or fish, vegetables and curd'],
        ['Snack', 'Fruit, curd or roasted chana'],
        ['Dinner', 'Egg curry or dal, roti and seasonal vegetables']
    ],
    'vegan' => [
        ['Breakfast', 'Oats with fortified soy milk, nuts and fruit'],
        ['Lunch', 'Rice or roti, chana or rajma and vegetables'],
        ['Snack', 'Fruit, roasted chana or peanuts'],
        ['Dinner', 'Tofu or dal, roti and seasonal vegetables']
    ]
];

// A sample seven-day routine. Exercise selection depends on training experience,
// not appearance, weight or body build.
$trainingPlans = [
    'beginner' => [
        'description' => 'Start with comfortable movement and learn correct form.',
        'days' => [
            [
                'Monday',
                'Full body',
                'Chair squats, wall push-ups, light rows',
                '1–2 sets of 8–12 reps'
            ],
            ['Tuesday', 'Easy cardio', 'Comfortable walk or cycling', '15–25 min'],
            ['Wednesday', 'Recovery', 'Light stretching or rest', 'At your comfort'],
            [
                'Thursday',
                'Full body',
                'Step-ups, wall push-ups, glute bridges',
                '1–2 sets of 8–12 reps'
            ],
            ['Friday', 'Easy cardio', 'Gentle walking or cycling', '15–25 min'],
            ['Saturday', 'Mobility', 'Gentle shoulder, hip and ankle movements', '10–15 min'],
            ['Sunday', 'Rest', 'Relax and recover', 'Rest day']
        ]
    ],
    'intermediate' => [
        'description' => 'Alternate upper and lower body sessions with recovery days.',
        'days' => [
            [
                'Monday',
                'Upper body',
                'Dumbbell press, cable row, shoulder press',
                '2–3 sets of 8–12 reps'
            ],
            [
                'Tuesday',
                'Lower body',
                'Goblet squats, leg press, glute bridges',
                '2–3 sets of 8–12 reps'
            ],
            ['Wednesday', 'Recovery', 'Comfortable walking and mobility', '20–30 min'],
            [
                'Thursday',
                'Upper body',
                'Push-ups, lat pulldown, dumbbell rows',
                '2–3 sets of 8–12 reps'
            ],
            ['Friday', 'Lower body', 'Step-ups, leg curls, calf raises', '2–3 sets of 8–12 reps'],
            ['Saturday', 'Cardio', 'Comfortable cycling or brisk walking', '20–30 min'],
            ['Sunday', 'Rest', 'Relax and recover', 'Rest day']
        ]
    ],
    'advanced' => [
        'description' => 'For experienced lifters with established technique and recovery habits.',
        'days' => [
            [
                'Monday',
                'Push',
                'Bench press, shoulder press, triceps extensions',
                '2–3 sets of 8–12 reps'
            ],
            ['Tuesday', 'Pull', 'Cable row, lat pulldown, biceps curls', '2–3 sets of 8–12 reps'],
            ['Wednesday', 'Legs', 'Squats, leg curls, calf raises', '2–3 sets of 8–12 reps'],
            ['Thursday', 'Recovery', 'Light walking, mobility or rest', 'At your comfort'],
            [
                'Friday',
                'Upper body',
                'Incline dumbbell press, rows, face pulls',
                '2–3 sets of 8–12 reps'
            ],
            ['Saturday', 'Lower body', 'Leg press, lunges, glute bridges', '2–3 sets of 8–12 reps'],
            ['Sunday', 'Rest', 'Relax and recover', 'Rest day']
        ]
    ]
];
function select_options($options, $selected) {
    foreach ($options as $key => $label) {
        echo '<option value="' .
            h($key) .
            '"' .
            ($selected === $key ? ' selected' : '') .
            '>' .
            h($label) .
            '</option>';
    }
}
