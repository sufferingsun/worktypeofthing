<?php
class SessionHandlerDB implements SessionHandlerInterface
{
    private PDO $db;
    private int $lifetime;
    
    public function __construct(PDO $db, int $lifetime = 1440)
    {
        $this->db = $db;
        $this->lifetime = $lifetime;
    }
    
    public function open(string $path, string $name): bool
    {
        return true;
    }
    
    public function close(): bool
    {
        return true;
    }
    
    public function read(string $id): string|false
    {
        $stmt = $this->db->prepare(
            'SELECT data FROM sessions WHERE id = :id'
            );
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetchColumn();
        
        if ($data === false) {
            return '';
        }
        
        $upd = $this->db->prepare(
            'UPDATE sessions SET last_activity = :t WHERE id = :id'
            );
        $upd->execute(['t' => time(), 'id' => $id]);
        
        return (string) $data;
    }
    
    public function write(string $id, string $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO sessions (id, data, last_activity)
             VALUES (:id, :data, :t)
             ON DUPLICATE KEY UPDATE data = VALUES(data), last_activity = VALUES(last_activity)'
            );
        return $stmt->execute([
            'id'   => $id,
            'data' => $data,
            't'    => time(),
        ]);
    }
    
    public function destroy(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
    
    public function gc(int $max_lifetime): int|false
    {
        $threshold = time() - $max_lifetime;
        $stmt = $this->db->prepare(
            'DELETE FROM sessions WHERE last_activity < :threshold'
            );
        $stmt->execute(['threshold' => $threshold]);
        return $stmt->rowCount();
    }
    
    public function create_sid(): string
    {
        return bin2hex(random_bytes(16));
    }
    
    public function validateId(string $id): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM sessions WHERE id = :id LIMIT 1'
            );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() !== false;
    }
}