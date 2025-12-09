<?php
require_once __DIR__ . '/BaseModel.php';

class User extends Model
{
    private string $table = 'users';

    public function findById(int $id): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db()->prepare("INSERT INTO {$this->table} (name, email, password, role) VALUES (:name, :email, :password, :role)");
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'] ?? 'student',
        ]);

        return (int)$this->db()->lastInsertId();
    }
}

