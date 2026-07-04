<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';

requireActiveSession();

$message = '';
$messageClass = '';

try {
    $user = findUserById((int) $_SESSION['user_id']);
} catch (RuntimeException $exception) {
    $user = null;
    $message = $exception->getMessage();
    $messageClass = 'error-text';
}

if (!$user) {
    destroyActiveSession();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmNewPassword = $_POST['confirm_new_password'] ?? '';

    if (!passwordMatches($currentPassword, $user['password'])) {
        $message = 'Current password is not the same with the old password.';
        $messageClass = 'error-text';
    } elseif ($newPassword === '' || $confirmNewPassword === '') {
        $message = 'Please enter and re-enter your new password.';
        $messageClass = 'error-text';
    } elseif ($newPassword !== $confirmNewPassword) {
        $message = 'New password and Re-Enter new password should be the same.';
        $messageClass = 'error-text';
    } elseif (passwordMatches($newPassword, $user['password'])) {
        $message = 'New password should not be the same as the old password.';
        $messageClass = 'error-text';
    } else {
        try {
            updateUserPassword((int) $user['id'], $newPassword);
            $user = findUserById((int) $user['id']);
            $message = 'Password reset successfully.';
            $messageClass = 'success-text';
        } catch (RuntimeException $exception) {
            $message = $exception->getMessage();
            $messageClass = 'error-text';
        }
    }
}

$fullName = trim($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']);
$rememberMeStatus = 'False';

if (
    ($_COOKIE['remember_username'] ?? '') === $user['username']
    && ($_COOKIE['remember_password'] ?? '') !== ''
) {
    $rememberMeStatus = 'True';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="user-page">
        <section class="user-info-box">
            <div class="user-header">
                <h1>User Information Form</h1>
                <a href="logout.php">Log-out</a>
            </div>

            <div class="user-details">
                <p><strong>Welcome</strong> <?php echo e($fullName); ?></p>
                <p><strong>Birthday:</strong> <?php echo e($user['birthday']); ?></p>
                <p><strong>Contact Details</strong></p>
                <p class="indent"><strong>Email:</strong> <?php echo e($user['email']); ?></p>
                <p class="indent"><strong>Contact:</strong> <?php echo e($user['contact_number']); ?></p>
                <p><strong>Remember me -</strong> <?php echo e($rememberMeStatus); ?></p>
            </div>

            <hr>

            <form method="post" action="home.php" class="reset-form">
                <h2>RESET PASSWORD</h2>

                <label for="current_password">Enter Current Password:</label>
                <input type="password" id="current_password" name="current_password" required>

                <label for="new_password">Enter New Password:</label>
                <input type="password" id="new_password" name="new_password" required>

                <label for="confirm_new_password">Re-Enter New Password:</label>
                <input type="password" id="confirm_new_password" name="confirm_new_password" required>

                <button type="submit">Reset Password</button>
            </form>

            <?php if ($message !== ''): ?>
                <p class="<?php echo e($messageClass); ?>"><?php echo e($message); ?></p>
            <?php endif; ?>

        </section>
    </main>
</body>
</html>
