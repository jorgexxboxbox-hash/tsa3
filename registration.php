<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';

redirectWhenLoggedIn();

$fields = [
    'first_name' => '',
    'middle_name' => '',
    'last_name' => '',
    'username' => '',
    'password' => '',
    'confirm_password' => '',
    'birthday' => '',
    'email' => '',
    'contact_number' => '',
];

$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$message = '';
$messageClass = '';

if ($submitted) {
    foreach ($fields as $key => $value) {
        $fields[$key] = trim($_POST[$key] ?? '');
    }

    if ($fields['password'] !== $fields['confirm_password']) {
        $message = 'Password and confirm password are not the same.';
        $messageClass = 'error-text';
    } else {
        try {
            createUser($fields);
            $message = 'Registration saved to the database. You can now log in.';
            $messageClass = 'success-text';
        } catch (mysqli_sql_exception $exception) {
            if ((int) $exception->getCode() === 1062) {
                $message = 'Username or email already exists.';
            } else {
                $message = 'Unable to save registration. Please check your database.';
            }

            $messageClass = 'error-text';
        } catch (RuntimeException $exception) {
            $message = $exception->getMessage();
            $messageClass = 'error-text';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="page-shell">
        <nav class="top-links">
            <a href="index.php">Index</a>
            <a href="login.php">Login</a>
        </nav>

        <section class="registration-module">
            <form method="post" action="registration.php" class="plain-form">
                <h1>My Personal Information</h1>

                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo e($fields['first_name']); ?>" required>

                <label for="middle_name">Middle Name</label>
                <input type="text" id="middle_name" name="middle_name" value="<?php echo e($fields['middle_name']); ?>" required>

                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo e($fields['last_name']); ?>" required>

                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo e($fields['username']); ?>" required>

                <label for="password">Password</label>
                <input type="text" id="password" name="password" value="<?php echo e($fields['password']); ?>" required>

                <label for="confirm_password">Confirm Password</label>
                <input type="text" id="confirm_password" name="confirm_password" value="<?php echo e($fields['confirm_password']); ?>" required>

                <label for="birthday">Birthday</label>
                <input type="text" id="birthday" name="birthday" value="<?php echo e($fields['birthday']); ?>" placeholder="January 30 1993" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e($fields['email']); ?>" required>

                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" value="<?php echo e($fields['contact_number']); ?>" required>

                <button type="submit">Submit</button>

            </form>

            <?php if ($message !== ''): ?>
                <p class="<?php echo e($messageClass); ?>"><?php echo e($message); ?></p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
