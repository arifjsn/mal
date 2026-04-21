<?php
namespace Models;

class ModelLaptop extends Model {
    protected $table = 'models';

    public function brand() {
        $db = \Database::getInstance();
        $model = $this->find($this->primaryKey);
        return $db->fetch("SELECT * FROM brands WHERE id = ?", [$model['brand_id'] ?? 0]);
    }

    public function getByBrand($brandId) {
        return $this->where('brand_id', $brandId);
    }
}
