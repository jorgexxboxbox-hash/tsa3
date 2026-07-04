<?php
const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'activity_b';

function database(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS);
        $connection->set_charset('utf8mb4');
        $connection->query('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $connection->select_db(DB_NAME);
        $connection->query(
            'CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                first_name VARCHAR(100) NOT NULL,
                middle_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                username VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                birthday VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                contact_number VARCHAR(30) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        return $connection;
    } catch (mysqli_sql_exception $exception) {
        throw new RuntimeException('Database connection failed. Make sure MySQL is running in XAMPP.');
    }
}

function createUser(array $user): int
{
    $db = database();
    $firstName = $user['first_name'];
    $middleName = $user['middle_name'];
    $lastName = $user['last_name'];
    $username = $user['username'];
    $password = password_hash($user['password'], PASSWORD_DEFAULT);
    $birthday = $user['birthday'];
    $email = $user['email'];
    $contactNumber = $user['contact_number'];

    $statement = $db->prepare(
        'INSERT INTO users (
            first_name,
            middle_name,
            last_name,
            username,
            password,
            birthday,
            email,
            contact_number
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $statement->bind_param(
        'ssssssss',
        $firstName,
        $middleName,
        $lastName,
        $username,
        $password,
        $birthday,
        $email,
        $contactNumber
    );
    $statement->execute();

    return $statement->insert_id;
}

function findUserByUsername(string $username): ?array
{
    $db = database();
    $statement = $db->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $statement->bind_param('s', $username);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result->fetch_assoc();

    return $user ?: null;
}

function findUserById(int $id): ?array
{
    $db = database();
    $statement = $db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $statement->bind_param('i', $id);
    $statement->execute();
    $result = $statement->get_result();
    $user = $result->fetch_assoc();

    return $user ?: null;
}

function passwordMatches(string $enteredPassword, string $savedPassword): bool
{
    return password_verify($enteredPassword, $savedPassword) || hash_equals($savedPassword, $enteredPassword);
}

function updateUserPassword(int $id, string $newPassword): void
{
    $db = database();
    $password = password_hash($newPassword, PASSWORD_DEFAULT);
    $statement = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
    $statement->bind_param('si', $password, $id);
    $statement->execute();
}
