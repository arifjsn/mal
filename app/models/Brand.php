<?php
namespace Models;

class Brand extends Model {
    protected $table = 'brands';

    public function models() {
        $db = \Database::getInstance();
        return $db->fetchAll("SELECT * FROM models WHERE brand_id = ?", [$this->find($this->primaryKey)['id'] ?? 0]);
    }

    public function laptops() {
        $db = \Database::getInstance();
        return $db->fetchAll("SELECT * FROM laptops WHERE brand_id = ?", [$this->find($this->primaryKey)['id'] ?? 0]);
    }
}
