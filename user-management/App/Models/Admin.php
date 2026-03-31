<?php
namespace App\Models;

use App\Core\AbstractUser;
use App\Core\AuthInterface;
use App\Core\LoggerTrait;

class Admin extends AbstractUser implements AuthInterface
{
    use LoggerTrait;

    public function userRole(): string { return 'admin'; }

    public function login(string $email, string $password): bool
    {
        if ($email === $this->email && $this->verifyPassword($password)) {
            $this->logActivity("Admin '{$this->name}' logged in.");
            return true;
        }
        return false;
    }

    public function logout(): void
    {
        $this->logActivity("Admin '{$this->name}' logged out.");
    }
}
