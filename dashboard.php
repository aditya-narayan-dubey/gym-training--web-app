<?php
require 'config.php';
require_login();
require 'plans.php';

$stmt = $pdo->prepare('SELECT * FROM fitness_plans WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$plan = $stmt->fetch();
$error = '';
$success = isset($_GET['saved']) ? 'Your personal plan has been saved.' : '';

// The profile remains filled in after login or a validation error.
$form = $plan ?: [
    'age' => '',
    'sex' => '',
    'height_cm' => '',
    'weight_kg' => '',
    'body_type' => 'unsure',
    'activity' => 'light',
    'experience' => 'beginner',
    'food_preference' => 'vegetarian'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        if (
            in_array(
                $key,
                [
                    'age',
                    'sex',
                    'height_cm',
                    'weight_kg',
                    'body_type',
                    'activity',
                    'experience',
                    'food_preference'
                ],
                true
            )
        ) {
            $form[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
        }
    }
    $age = filter_var($form['age'], FILTER_VALIDATE_INT);
    $height = filter_var($form['height_cm'], FILTER_VALIDATE_FLOAT);
    $weight = filter_var($form['weight_kg'], FILTER_VALIDATE_FLOAT);

    if (!verify_csrf()) {
        $error = 'Session expired. Please try again.';
    } elseif (
        $age === false ||
        $age < 19 ||
        $age > 78 ||
        $height === false ||
        $height < 130 ||
        $height > 220 ||
        $weight === false ||
        $weight < 35 ||
        $weight > 200
    ) {
        $error = 'Enter valid adult age (19–78), height (130–220 cm) and weight (35–200 kg).';
    } elseif (
        !isset(
            $sexOptions[$form['sex']],
            $bodyTypes[$form['body_type']],
            $activityLevels[$form['activity']],
            $levels[$form['experience']],
            $preferences[$form['food_preference']]
        )
    ) {
        $error = 'Select valid options for all fields.';
    } else {
        $calories = calculate_calories(
            $age,
            $form['sex'],
            $height,
            $weight,
            $activityFactors[$form['activity']]
        );
        // Prepared statements keep the user's inputs separate from SQL commands.
        $stmt = $pdo->prepare('INSERT INTO fitness_plans
            (user_id, age, sex, height_cm, weight_kg, body_type, activity, experience, food_preference, calories)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE age = VALUES(age), sex = VALUES(sex),
            height_cm = VALUES(height_cm), weight_kg = VALUES(weight_kg),
            body_type = VALUES(body_type), activity = VALUES(activity),
            experience = VALUES(experience), food_preference = VALUES(food_preference),
            calories = VALUES(calories)');
        $stmt->execute([
            $_SESSION['user_id'],
            $age,
            $form['sex'],
            $height,
            $weight,
            $form['body_type'],
            $form['activity'],
            $form['experience'],
            $form['food_preference'],
            $calories
        ]);
        redirect('dashboard.php?saved=1#results');
    }
}
$activeLevel = $plan ? $plan['experience'] : 'beginner';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard | FitTrack</title>
        <link rel="stylesheet" href="assets/style.css">
        <script src="assets/script.js" defer></script>
    </head>
    <body>
        <header class="site-header">
            <div class="nav">
                <a class="brand" href="dashboard.php"><span class="brand-mark">F</span> FitTrack</a>
                <nav aria-label="Main navigation">
                    <a href="#calculator">Calculator</a>
                    <a href="#nutrition">Nutrition</a>
                    <a href="#training">Training</a>
                </nav>

                <form method="post" action="logout.php" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <button type="submit" class="outline">Log out</button>
                </form>
            </div>
        </header>

        <main class="dashboard">
            <section class="welcome">
                <div>
                    <span class="eyebrow">YOUR FITNESS DASHBOARD</span>
                    <h1>Welcome, <?= h($_SESSION['name']) ?>!</h1>
                    <p>Calculate your energy needs and build a training routine at your level.</p>
                </div>
                <div class="welcome-status">
                    <span class="status-dot"></span><?= $plan ? 'Plan saved' : 'Ready to start' ?>
                </div>
            </section>
            <?php if ($error): ?>
                <div class="notice error" role="alert"><?= h($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($success && !$error): ?>
                <div class="notice success" role="status"><?= h($success) ?>
                </div>
            <?php endif; ?>
            <div class="top-grid">

                <section class="panel" id="calculator">
                    <h2>Fitness calculator</h2>
                    <p class="muted">Enter your details to create or update your plan.</p>

                    <form method="post" id="fitnessForm">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <div class="form-grid">
                            <div>
                                <label for="age">Age (years)</label>
                                <input
                                    type="number"
                                    id="age"
                                    name="age"
                                    min="19"
                                    max="78"
                                    required
                                    placeholder="22"
                                    value="<?= h($form['age']) ?>"
                                >
                            </div>
                            <div>
                                <label for="sex">Sex used for formula</label>
                                <select id="sex" name="sex" required>
                                    <option value="">Select</option>
                                    <?php select_options($sexOptions, $form['sex']); ?>
                                </select>
                            </div>
                            <div>
                                <label for="height">Height (cm)</label>
                                <input
                                    type="number"
                                    id="height"
                                    name="height_cm"
                                    step="0.1"
                                    min="130"
                                    max="220"
                                    required
                                    placeholder="170"
                                    value="<?= h($form['height_cm']) ?>"
                                >
                            </div>
                            <div>
                                <label for="weight">Weight (kg)</label>
                                <input
                                    type="number"
                                    id="weight"
                                    name="weight_kg"
                                    step="0.1"
                                    min="35"
                                    max="200"
                                    required
                                    placeholder="65"
                                    value="<?= h($form['weight_kg']) ?>"
                                >
                            </div>
                            <div>
                                <label for="bodyType">Body build</label>
                                <select id="bodyType" name="body_type">
                                    <?php select_options($bodyTypes, $form['body_type']); ?>
                                </select>
                            </div>
                            <div>
                                <label for="activity">Activity level</label>
                                <select id="activity" name="activity">
                                    <?php select_options($activityLevels, $form['activity']); ?>
                                </select>
                            </div>
                            <div>
                                <label for="experience">Training experience</label>
                                <select id="experience" name="experience">
                                    <?php select_options($levels, $form['experience']); ?>
                                </select>
                            </div>
                            <div>
                                <label for="food">Food preference</label>
                                <select id="food" name="food_preference">
                                    <?php select_options($preferences, $form['food_preference']); ?>
                                </select>
                            </div>
                        </div>
                        <p class="small muted">
                            Body build is a profile preference only. It does not change energy needs or
                            justify a restrictive diet.
                        </p>
                        <div class="live-preview" id="livePreview" aria-live="polite">Fill in your details to preview estimated maintenance energy.</div>
                        <button class="primary" type="submit">Calculate &amp; save plan</button>
                    </form>
                </section>

                <section class="panel result-panel" id="results">
                    <h2>Your saved result</h2>
                    <?php if ($plan): ?>
                        <div class="calorie-result">
                            <span class="muted">Estimated daily maintenance energy</span>
                            <?php if ($plan['calories'] >= 1500 && $plan['calories'] <= 4500): ?>
                                <div class="calorie-number"><?= number_format((int)$plan['calories']) ?> <span>kcal/day</span>
                                </div>
                                <p>Approximate energy for maintaining your current weight.</p>
                            <?php else: ?>
                                <h3>Individual assessment recommended</h3>
                                <p>
                                    Your estimate is outside this demo calculator's display range. This
                                    range is a software limitation, not a recommended intake.
                                </p>
                            <?php endif; ?>
                        </div>
                        <dl class="profile-summary">
                            <div>
                                <dt>Body build</dt>
                                <dd><?= h($bodyTypes[$plan['body_type']]) ?></dd>
                            </div>
                            <div>
                                <dt>Activity</dt>
                                <dd><?= h($activityLevels[$plan['activity']]) ?></dd>
                            </div>
                            <div>
                                <dt>Training level</dt>
                                <dd><?= h($levels[$plan['experience']]) ?></dd>
                            </div>
                            <div>
                                <dt>Food choice</dt>
                                <dd><?= h($preferences[$plan['food_preference']]) ?></dd>
                            </div>
                        </dl>
                        <a class="secondary" href="#nutrition">View your nutrition and training</a>
                    <?php else: ?>
                        <div class="empty-state">
                            <span class="empty-icon">+</span>
                            <h3>No plan yet</h3>
                            <p>
                                Complete the calculator to see and save your calorie estimate, meal
                                suggestions and recommended training level.
                            </p>
                        </div>
                    <?php endif; ?>
                    <p class="small muted result-note">
                        This is an educational adult estimate, not a prescribed calorie target. It is not
                        designed for pregnancy, eating disorders or medical conditions. Individual needs
                        vary.
                    </p>
                </section>
            </div>

            <section class="panel nutrition-panel" id="nutrition">
                <div class="section-heading">
                    <div>
                        <h2>Daily meal ideas</h2>
                        <p class="muted">Balanced example meals based on your food preference.</p>
                    </div>
                    <?php if ($plan): ?>
                        <span class="tag"><?= h($preferences[$plan['food_preference']]) ?></span>
                    <?php endif; ?>
                </div>
                <?php if ($plan): ?>
                    <div class="meal-grid">
                        <?php foreach ($mealPlans[$plan['food_preference']] as $meal): ?>

                            <article class="meal">
                                <h3><?= h($meal[0]) ?></h3>
                                <p><?= h($meal[1]) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="small muted">
                        Adjust portions to hunger, activity and individual needs. Drink water regularly,
                        choose varied foods, and adapt meals to allergies and dietary restrictions.
                    </p>
                <?php else: ?>
                    <p class="placeholder">Your meal suggestions will appear after saving your fitness details.</p>
                <?php endif; ?>
            </section>

            <section class="panel" id="training">
                <div class="section-heading">
                    <div>
                        <h2>Weekly training plan</h2>
                        <p class="muted">Explore three levels. Your saved experience opens its matching tab.</p>
                    </div>
                    <a class="secondary" href="training.php">Open training guide &rarr;</a>
                </div>
                <div class="tabs" role="tablist" aria-label="Training levels" id="trainingTabs">
                    <?php foreach ($levels as $key => $label): ?>
                        <button
                            type="button"
                            role="tab"
                            id="tab-<?= h($key) ?>"
                            data-level="<?= h($key) ?>"
                            aria-controls="panel-<?= h($key) ?>"
                            aria-selected="<?= $key === $activeLevel ? 'true' : 'false' ?>"
                            class="tab <?= $key === $activeLevel ? 'active' : '' ?>"
                        ><?= h($label) ?></button>
                    <?php endforeach; ?>
                </div>
                <?php foreach ($trainingPlans as $key => $routine): ?>
                    <div
                        id="panel-<?= h($key) ?>"
                        class="training-content"
                        role="tabpanel"
                        aria-labelledby="tab-<?= h($key) ?>"
                        <?= $key === $activeLevel ? '' : 'hidden' ?>
                    >
                        <p class="muted"><?= h($routine['description']) ?></p>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Focus</th>
                                        <th>Exercises</th>
                                        <th>Volume</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($routine['days'] as $day): ?>
                                        <tr>
                                            <?php foreach ($day as $column): ?>
                                                <td><?= h($column) ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endforeach; ?>
                <p class="small muted">
                    Warm up before exercise. Use comfortable resistance and controlled form; rest as
                    needed. Start at the appropriate experience level, stop if you feel pain or
                    dizziness, and seek qualified guidance if needed.
                </p>
            </section>
        </main>

        <footer>FitTrack &copy; <?= date('Y') ?> · IWT educational project</footer>
    </body>
</html>
