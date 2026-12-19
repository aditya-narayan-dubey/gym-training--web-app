<?php
require 'config.php';
if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}
$error = '';
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
    $email = strtolower(trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
    if (!verify_csrf()) {
        $error = 'Session expired. Please try again.';
    } elseif (
        strlen($name) < 2 ||
        strlen($name) > 80 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 190
    ) {
        $error = 'Enter a valid name and email.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Password must be 8–72 bytes.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'This email is already registered. Please log in.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)'
                );
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                session_regenerate_id(true);
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['name'] = $name;
                redirect('dashboard.php');
            } catch (PDOException $e) {
                $error = 'Could not create your account. Please check your details and try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Create account | FitTrack</title>
        <link rel="stylesheet" href="assets/style.css">
        <script src="assets/script.js" defer></script>
    </head>
    <body class="auth-page">
        <main class="auth-shell">
            <section class="auth-intro">
                <a class="brand" href="index.php"><span class="brand-mark">F</span> FitTrack</a>
                <div>
                    <span class="eyebrow">GYM TRAINING</span>
                    <h1>Small steps.<br>Stronger you.</h1>
                    <p>Build a simple personal routine with a nutrition estimate and training plan.</p>
                </div>
                <span class="auth-foot">Plan your training. Find your rhythm.</span>
            </section>

            <section class="auth-form">
                <h2>Create your account</h2>
                <p class="muted">Start with your personal fitness profile.</p>
                <?php if ($error): ?>
                    <div class="notice error" role="alert"><?= h($error) ?>
                    </div>
                <?php endif; ?>

                <form method="post" id="registerForm">
                    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                    <label for="name">Full name</label>
                    <input
                        id="name"
                        name="name"
                        placeholder="Your name"
                        value="<?= h($name) ?>"
                        minlength="2"
                        maxlength="80"
                        required
                        autocomplete="name"
                    >
                    <label for="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="you@example.com"
                        value="<?= h($email) ?>"
                        maxlength="190"
                        required
                        autocomplete="email"
                    >
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            minlength="8"
                            maxlength="72"
                            required
                            autocomplete="new-password"
                            placeholder="At least 8 characters"
                        >
                        <button
                            type="button"
                            class="text-button"
                            id="togglePassword"
                            aria-label="Show password"
                        >Show</button>
                    </div>
                    <label for="confirmPassword">Confirm password</label>
                    <input
                        id="confirmPassword"
                        name="confirm_password"
                        type="password"
                        minlength="8"
                        maxlength="72"
                        required
                        autocomplete="new-password"
                        placeholder="Repeat password"
                    >
                    <p class="form-error" id="formError" role="alert"></p>
                    <button type="submit" class="primary">Create account</button>
                </form>
                <p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
            </section>
        </main>
    </body>
</html>
