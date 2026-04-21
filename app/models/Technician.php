<?php
namespace Models;

class Technician extends Model {
    protected $table = 'technicians';

    public function laptops() {
        $db = \Database::getInstance();
        return $db->fetchAll("SELECT * FROM laptops WHERE technician_id = ?", [$this->find($this->primaryKey)['id'] ?? 0]);
    }
}
