<?php
require 'config.php';
if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!verify_csrf()) {
        $error = 'Session expired. Please try again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            redirect('dashboard.php');
        }
        $error = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Log in | FitTrack</title>
        <link rel="stylesheet" href="assets/style.css">
        <script src="assets/script.js" defer></script>
    </head>
    <body class="auth-page">
        <main class="auth-shell">
            <section class="auth-intro">
                <a class="brand" href="index.php"><span class="brand-mark">F</span> FitTrack</a>
                <div>
                    <span class="eyebrow">GYM TRAINING</span>
                    <h1>Train with<br>purpose.</h1>
                    <p>Your training and nutrition routine, all in one simple place.</p>
                </div>
                <span class="auth-foot">Consistency over perfection.</span>
            </section>

            <section class="auth-form">
                <h2>Welcome back</h2>
                <p class="muted">Log in to access your personal plan.</p>
                <?php if ($error): ?>
                    <div class="notice error" role="alert"><?= h($error) ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="<?= h($email) ?>"
                        required
                        autocomplete="email"
                        maxlength="190"
                        placeholder="you@example.com"
                    >
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter password"
                        >
                        <button
                            type="button"
                            class="text-button"
                            id="togglePassword"
                            aria-label="Show password"
                        >Show</button>
                    </div>
                    <button type="submit" class="primary">Log in</button>
                </form>
                <p class="auth-switch">New to FitTrack? <a href="register.php">Create account</a></p>
            </section>
        </main>
    </body>
</html>
