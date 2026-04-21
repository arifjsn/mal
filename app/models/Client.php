<?php
namespace Models;

class Client extends Model {
    protected $table = 'clients';

    public function laptops() {
        $db = \Database::getInstance();
        return $db->fetchAll("SELECT * FROM laptops WHERE client_id = ?", [$this->find($this->primaryKey)['id'] ?? 0]);
    }

    public function getWithCount() {
        $db = \Database::getInstance();
        try {
            return $db->fetchAll("
                SELECT c.*, COUNT(l.id) as laptop_count
                FROM {$this->table} c
                LEFT JOIN laptops l ON c.id = l.client_id
                GROUP BY c.id
                ORDER BY c.created_at DESC
            ");
        } catch (\Exception $e) {
            // Fallback: simple query without join
            return $db->fetchAll("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        }
    }
}
