<?php
require_once __DIR__ . '/BaseModel.php';

class Reclamation extends Model
{
    private string $table = 'reclamations';

    public function findAll(array $filters = []): array
    {
        $sql = "SELECT r.*, s.name AS section_name, u.name AS user_name
                FROM {$this->table} r
                JOIN sections s ON r.section_id = s.id
                JOIN users u ON r.user_id = u.id";

        $clauses = [];
        $params = [];

        if (!empty($filters['section_id'])) {
            $clauses[] = 'r.section_id = :section_id';
            $params['section_id'] = $filters['section_id'];
        }

        if (!empty($filters['user_id'])) {
            $clauses[] = 'r.user_id = :user_id';
            $params['user_id'] = $filters['user_id'];
        }

        if (!empty($filters['status'])) {
            $clauses[] = 'r.status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $clauses[] = '(r.title LIKE :search OR r.content LIKE :search OR u.name LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if ($clauses) {
            $sql .= ' WHERE ' . implode(' AND ', $clauses);
        }

        $sql .= ' ORDER BY r.created_at DESC';

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT r.*, s.name AS section_name, u.name AS user_name
                FROM {$this->table} r
                JOIN sections s ON r.section_id = s.id
                JOIN users u ON r.user_id = u.id
                WHERE r.id = :id";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function create(array $data): int
    {
        $fields = ['user_id', 'section_id', 'title', 'content', 'status'];
        $values = [':user_id', ':section_id', ':title', ':content', ':status'];
        $params = [
            'user_id' => $data['user_id'],
            'section_id' => $data['section_id'],
            'title' => $data['title'],
            'content' => $data['content'],
            'status' => $data['status'] ?? 'open',
        ];

        // Add optional fields if present
        if (isset($data['priority'])) {
            $fields[] = 'priority';
            $values[] = ':priority';
            $params['priority'] = $data['priority'];
        }

        if (isset($data['attachment'])) {
            $fields[] = 'attachment';
            $values[] = ':attachment';
            $params['attachment'] = $data['attachment'];
        }

        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ")
                VALUES (" . implode(', ', $values) . ")";

        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);

        return (int)$this->db()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sets = ['section_id = :section_id', 'title = :title', 'content = :content', 'status = :status'];
        $params = [
            'section_id' => $data['section_id'],
            'title' => $data['title'],
            'content' => $data['content'],
            'status' => $data['status'],
            'id' => $id,
        ];

        // Add optional fields if present
        if (isset($data['priority'])) {
            $sets[] = 'priority = :priority';
            $params['priority'] = $data['priority'];
        }

        if (isset($data['attachment'])) {
            $sets[] = 'attachment = :attachment';
            $params['attachment'] = $data['attachment'];
        }

        $sql = "UPDATE {$this->table}
                SET " . implode(', ', $sets) . "
                WHERE id = :id";

        $stmt = $this->db()->prepare($sql);

        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function updateVisibility(int $id, int $isHidden): bool
    {
        $sql = "UPDATE {$this->table} SET is_hidden = :is_hidden WHERE id = :id";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([
            'is_hidden' => $isHidden,
            'id' => $id,
        ]);
    }

    public function count(): int
    {
        $stmt = $this->db()->query("SELECT COUNT(*) FROM {$this->table}");
        return (int)$stmt->fetchColumn();
    }

    public function countByStatus(): array
    {
        $stmt = $this->db()->query("SELECT status, COUNT(*) as count FROM {$this->table} GROUP BY status");
        return $stmt->fetchAll();
    }

    public function countBySection(): array
    {
        $sql = "SELECT s.name, COUNT(r.id) as count 
                FROM sections s 
                LEFT JOIN reclamations r ON s.id = r.section_id 
                GROUP BY s.id, s.name";
        $stmt = $this->db()->query($sql);
        return $stmt->fetchAll();
    }

    public function getSections(): array
    {
        $stmt = $this->db()->query('SELECT id, name FROM sections ORDER BY name');
        return $stmt->fetchAll();
    }
}

