<?php
namespace Controllers;

use Models\ModelLaptop;
use Models\Brand;

class ModelController extends Controller {
    public function index() {
        $model = new ModelLaptop();
        $brand = new Brand();
        $db = \Database::getInstance();
        $models = $db->fetchAll("
            SELECT m.*, b.name as brand_name
            FROM models m
            LEFT JOIN brands b ON m.brand_id = b.id
            ORDER BY m.created_at DESC
        ");
        $brands = $brand->all();
        $pageTitle = 'Manajemen Model Laptop';

        require __DIR__ . '/../views/admin/models/index.php';
    }

    public function create() {
        $brands = (new Brand())->all();
        $pageTitle = 'Tambah Model';
        
        require __DIR__ . '/../views/admin/models/create.php';
    }

    public function store() {
        $model = new ModelLaptop();
        
        $data = [
            'brand_id' => $_POST['brand_id'],
            'name' => $_POST['name'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        $model->create($data);
        $_SESSION['toast_message'] = 'Model berhasil ditambahkan!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/models');
        
    }

    public function edit($id) {
        $modelModel = new ModelLaptop();
        $model = $modelModel->find($id);
        $brands = (new Brand())->all();
        $pageTitle = 'Edit Model';
        
        require __DIR__ . '/../views/admin/models/edit.php';
    }

    public function update($id) {
        $model = new ModelLaptop();
        
        $data = [
            'brand_id' => $_POST['brand_id'],
            'name' => $_POST['name'],
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $model->update($id, $data);
        $_SESSION['toast_message'] = 'Model berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/models');
        
    }

    public function delete($id) {
        $model = new ModelLaptop();
        $model->delete($id);
        
        $_SESSION['toast_message'] = 'Model berhasil dihapus!';
        $_SESSION['toast_type'] = 'success';
        $this->json(['success' => true]);
    }
}
