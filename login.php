<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';

redirectWhenLoggedIn();

$error = '';
$formUsername = $_COOKIE['remember_username'] ?? '';
$formPassword = $_COOKIE['remember_password'] ?? '';
$rememberChecked = $formUsername !== '' || $formPassword !== '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formUsername = trim($_POST['username'] ?? '');
    $formPassword = $_POST['password'] ?? '';
    $rememberChecked = isset($_POST['remember_me']);

    try {
        $user = findUserByUsername($formUsername);

        if ($user && passwordMatches($formPassword, $user['password'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];

            if ($rememberChecked) {
                setcookie('remember_username', $formUsername, time() + (86400 * 30));
                setcookie('remember_password', $formPassword, time() + (86400 * 30));
            } else {
                setcookie('remember_username', '', time() - 3600);
                setcookie('remember_password', '', time() - 3600);
            }

            header('Location: home.php');
            exit;
        }

        if (!$rememberChecked) {
            setcookie('remember_username', '', time() - 3600);
            setcookie('remember_password', '', time() - 3600);
        }

        $error = 'Invalid username or password.';
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="login-box-page">
        <nav class="top-links login-links">
            <a href="index.php">Index</a>
            <a href="login.php">Login</a>
        </nav>

        <section class="activity-login-box">
            <h1>Log-In Form</h1>
            <form method="post" action="login.php" class="login-form">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo e($formUsername); ?>" required>

                <label for="login_password">Password</label>
                <input type="password" id="login_password" name="password" value="<?php echo e($formPassword); ?>" required>

                <div class="remember-row">
                    <label class="checkbox-label" for="remember_me">
                        Remember Me
                        <input type="checkbox" id="remember_me" name="remember_me" <?php echo $rememberChecked ? 'checked' : ''; ?>>
                    </label>
                </div>

                <button type="submit">Login</button>

                <?php if ($error !== ''): ?>
                    <p class="error-text"><?php echo e($error); ?></p>
                <?php endif; ?>
            </form>

        </section>
    </main>
</body>
</html>
