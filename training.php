<?php
require 'config.php';
require_login();
require 'plans.php';

$stmt = $pdo->prepare('SELECT experience FROM fitness_plans WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$saved = $stmt->fetchColumn() ?: 'beginner';
$today = (int) (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('N') - 1;
$level =
    is_string($_GET['level'] ?? null) && isset($levels[$_GET['level']]) ? $_GET['level'] : $saved;
$day = filter_var($_GET['day'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 6, 'default' => $today]
]);
$days = $trainingPlans[$level]['days'];
[$weekday, $focus, $summary, $volume] = $days[$day];
require 'training-sessions.php';
$cards = $sessions[$level][$day];
$library = json_decode(
    file_get_contents(__DIR__ . '/assets/repdb/exercises.json'),
    true,
    512,
    JSON_THROW_ON_ERROR
);
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($focus) ?> | FitTrack Training</title>
        <link rel="stylesheet" href="assets/style.css">
        <link rel="stylesheet" href="assets/training.css">
        <script defer src="assets/training.js"></script>
    </head>
    <body>
        <header class="site-header">
            <div class="nav">
                <a class="brand" href="dashboard.php"><span class="brand-mark">F</span> FitTrack</a>
                <a href="dashboard.php#training">&larr; Weekly plan</a>
            </div>
        </header>

        <main class="guide">
            <section class="welcome">
                <div>
                    <span class="eyebrow"><?= $day === $today ? 'Today &middot; ' : '' ?><?= h($weekday) ?> / Training</span>
                    <h1><?= h($focus) ?></h1>
                    <p><?= h($summary) ?></p>
                </div>
                <nav class="levels" aria-label="Training level">
                    <?php foreach ($levels as $key => $label): ?>
                        <a
                            href="?level=<?= h($key) ?>&amp;day=<?= $day ?>"
                            <?= $level === $key ? 'aria-current="page"' : '' ?>
                        ><?= h($label) ?></a>
                    <?php endforeach; ?>
                </nav>
            </section>
            <nav class="week" aria-label="Choose a workout day">
                <?php foreach ($days as $i => $entry): ?>
                    <a
                        href="?level=<?= h($level) ?>&amp;day=<?= $i ?>"
                        aria-label="<?= h($entry[0].', '.$entry[1]) ?>"
                        <?= $day === $i ? 'aria-current="page"' : '' ?>
                    >
                        <strong><?= substr($entry[0],0,3) ?></strong>
                        <span><?= h($entry[1]) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <?php if (!$cards): ?>

                <section class="panel">
                    <h2>Rest day</h2>
                    <p>No exercises scheduled. Take the day off and recover.</p>
                    <a href="?level=<?= h($level) ?>&amp;day=0">Preview Monday &rarr;</a>
                </section>
            <?php else: ?>
                <div class="section-heading">
                    <div>
                        <h2><?= h($levels[$level]) ?> workout</h2>
                        <p class="muted">
                            <?= h($guidance[$level][$day] ?? 'Complete each exercise in order. Rest between sets as needed.') ?>
                        </p>
                    </div>
                    <div class="clock" hidden>
                        <output role="timer" aria-label="Elapsed time">00:00</output>
                        <button class="secondary" type="button">Start timer</button>
                        <button class="outline" type="button">Reset</button>
                    </div>
                </div>
                <?php foreach ($cards as $index => $id):
                    $move = $library[$id];
                    $target = $targets[$level][$day][$index] ?? $volume;

                    if (in_array($id, ['single-arm-db-row', 'step-ups', 'reverse-lunge'], true)) {
                        $target .= ' per side';
                    }
                ?>

                    <article class="panel exercise">
                        <div class="poses">
                            <?php foreach ($move['images'] as $image):
                                $pose = strpos($image, '-start.') !== false
                                    ? 'Start'
                                    : (strpos($image, '-peak.') !== false ? 'Peak' : 'Position');
                            ?>
                                <figure>
                                    <img
                                        width="512"
                                        height="512"
                                        src="assets/repdb/<?= h($image) ?>"
                                        alt="<?= h($move['name'].' — '.$pose) ?>"
                                    >
                                    <figcaption><?= $pose ?></figcaption>
                                </figure>
                            <?php endforeach; ?>
                        </div>
                        <div>
                            <span class="eyebrow">Exercise <?= sprintf('%02d', $index+1) ?></span>
                            <h2><?= h($move['name']) ?></h2>
                            <strong class="tag"><?= h($target) ?></strong>
                            <p><?= h($move['steps'][0]) ?></p>
                            <details>
                                <summary>How to do it</summary>
                                <ol>
                                    <?php foreach ($move['steps'] as $step): ?>
                                        <li><?= h($step) ?></li>
                                    <?php endforeach; ?>
                                </ol>
                            </details>
                        </div>
                    </article>
                <?php endforeach; ?>
                <p class="muted small">
                    Warm up before exercise. Use comfortable resistance and controlled form. Stop if you
                    feel pain or dizziness.
                </p>
            <?php endif; ?>
        </main>

        <footer>
            <a href="https://repdb.co/">Exercise data by RepDB (repdb.co)</a>
        </footer>
    </body>
</html>
