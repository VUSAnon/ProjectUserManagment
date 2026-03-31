<?php
namespace App\Services;

use App\Models\Admin;
use App\Models\RegularUser;
use App\Core\AbstractUser;

class AuthService
{
    /**
     * Attempts login: looks up DB, verifies password, starts session.
     * Returns the user object on success, null on failure.
     */
    public function attempt(string $email, string $password): ?AbstractUser
    {
        $row = DatabaseService::findByEmail($email);
        if (!$row) {
            return null;
        }

        // Hydrate the correct class based on role
        $user = $row['role'] === 'admin'
            ? new Admin((int)$row['id'], $row['name'], $row['email'], $row['password'])
            : new RegularUser((int)$row['id'], $row['name'], $row['email'], $row['password']);

        if (!$user->login($email, $password)) {
            return null;
        }

        // Persist minimal info in session (never the hash)
        $_SESSION['user_id']   = $user->getId();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->userRole();

        return $user;
    }

    /**
     * Destroys the session and calls the user's logout() if user is passed.
     */
    public function terminate(?AbstractUser $user = null): void
    {
        if ($user) {
            $user->logout();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    /** Returns a hydrated user object from the current session, or null. */
    public function currentUser(): ?AbstractUser
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        $row = DatabaseService::findById((int)$_SESSION['user_id']);
        if (!$row) {
            return null;
        }
        return $row['role'] === 'admin'
            ? new Admin((int)$row['id'], $row['name'], $row['email'], $row['password'])
            : new RegularUser((int)$row['id'], $row['name'], $row['email'], $row['password']);
    }
}
