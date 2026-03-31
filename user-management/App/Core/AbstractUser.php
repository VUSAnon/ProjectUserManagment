<?php
namespace App\Core;

abstract class AbstractUser
{
    protected int    $id;
    protected string $name;
    protected string $email;
    protected string $password;

    public function __construct(int $id, string $name, string $email, string $hashedPassword)
    {
        $this->id       = $id;
        $this->name     = $name;
        $this->email    = $email;
        $this->password = $hashedPassword; // already hashed when loaded from DB
    }

    public function getId():    int    { return $this->id;    }
    public function getName():  string { return $this->name;  }
    public function getEmail(): string { return $this->email; }

    public function verifyPassword(string $plain): bool
    {
        return password_verify($plain, $this->password);
    }

    // Every child class must declare its role
    abstract public function userRole(): string;
}
