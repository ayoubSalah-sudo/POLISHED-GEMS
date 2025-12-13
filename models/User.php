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

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $values[$key] = $value;
        }
        
        $values['id'] = $id;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db()->prepare($sql);
        
        return $stmt->execute($values);
    }

    public function getBannedUsers(): array
    {
        $stmt = $this->db()->query("SELECT id, name, email, ban_reason, banned_at FROM users WHERE is_banned = 1 ORDER BY banned_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

