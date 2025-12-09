<?php
require_once __DIR__ . '/BaseModel.php';

class Response extends Model
{
    private string $table = 'responses';

    public function findById(int $id): ?array
    {
        $sql = "SELECT resp.*, admin.name AS admin_name
                FROM {$this->table} resp
                JOIN users admin ON resp.user_id = admin.id
                WHERE resp.id = :id";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function findByReclamationId(int $reclamationId): array
    {
        $sql = "SELECT resp.*, admin.name AS admin_name
                FROM {$this->table} resp
                JOIN users admin ON resp.user_id = admin.id
                WHERE resp.reclamation_id = :reclamation_id
                ORDER BY resp.created_at ASC";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['reclamation_id' => $reclamationId]);

        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} (reclamation_id, user_id, content)
                VALUES (:reclamation_id, :user_id, :content)";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute([
            'reclamation_id' => $data['reclamation_id'],
            'user_id' => $data['user_id'],
            'content' => $data['content'],
        ]);

        return (int)$this->db()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table}
                SET content = :content
                WHERE id = :id";

        $stmt = $this->db()->prepare($sql);

        return $stmt->execute([
            'content' => $data['content'],
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

