<?php
namespace Models;

class OfficeType extends Model {
    protected $table = 'office_types';

    public function laptops() {
        $db = \Database::getInstance();
        return $db->fetchAll("SELECT * FROM laptops WHERE office_type_id = ?", [$this->find($this->primaryKey)['id'] ?? 0]);
    }
}
