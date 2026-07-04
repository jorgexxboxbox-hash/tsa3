<?php
require_once __DIR__ . '/auth.php';

redirectWhenLoggedIn();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP Modules</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="page-shell start-page">
        <section class="module-panel">
            <h1>PHP Activity Modules</h1>
            <p class="muted">Choose a module to open.</p>

            <div class="action-row">
                <a class="button-link" href="registration.php">Registration</a>
                <a class="button-link" href="login.php">Login</a>
            </div>
        </section>
    </main>
</body>
</html>
