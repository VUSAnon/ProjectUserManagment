<?php
namespace App\Services;

use PDO;
use PDOException;

class DatabaseService
{
    private static ?PDO $pdo = null;

    /** Returns a singleton PDO connection */
    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            require_once __DIR__ . '/../../config.php';

            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('<p style="color:red">Database connection failed: ' . htmlspecialchars($e->getMessage()) . '</p>');
            }
        }
        return self::$pdo;
    }

    /** Find a user row by email */
    public static function findByEmail(string $email): ?array
    {
        $stmt = self::getConnection()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Find a user row by id */
    public static function findById(int $id): ?array
    {
        $stmt = self::getConnection()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Insert a new user, returns new id or false */
    public static function createUser(string $name, string $email, string $password, string $role = 'user'): int|false
    {
        // Check email uniqueness first
        if (self::findByEmail($email)) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = self::getConnection()->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $hash, $role]);
        return (int) self::getConnection()->lastInsertId();
    }

    /** Return all users (admin view) */
    public static function getAllUsers(): array
    {
        return self::getConnection()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id')->fetchAll();
    }
}
