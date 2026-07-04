<?php
require_once __DIR__ . '/auth.php';

destroyActiveSession();

header('Location: login.php');
exit;
