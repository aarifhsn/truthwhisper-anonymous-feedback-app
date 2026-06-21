<?php

declare(strict_types=1);

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function userExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function register(string $name, string $email, string $password): bool
    {
        if ($this->userExists($email)) {
            return false;
        }
        // Hash the RAW password — escaping it would corrupt the bcrypt input.
        $slug = bin2hex(random_bytes(4));
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, slug, password) VALUES (:name, :email, :slug, :password)'
        );
        return $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':slug'     => $slug,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function login(string $email, string $password): bool
    {
        $row = $this->findByEmail($email);
        if (!$row) {
            return false;
        }
        if (!password_verify($password, $row['password'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        $_SESSION['email']     = $row['email'];
        $_SESSION['name']      = $row['name'];
        $_SESSION['user_id']   = (int) $row['id'];
        return true;
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public function getUserName(): string
    {
        return $_SESSION['name'] ?? 'Guest';
    }

    public function getCurrentUser(): ?array
    {
        $id = $this->id();
        if ($id === null) {
            return null;
        }
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
