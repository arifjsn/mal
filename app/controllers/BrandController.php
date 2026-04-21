<?php
namespace Controllers;

use Models\Brand;

class BrandController extends Controller {
    public function index() {
        $brand = new Brand();
        $brands = $brand->all();
        $pageTitle = 'Manajemen Brand';
        
        require __DIR__ . '/../views/admin/brands/index.php';
    }

    public function create() {
        $data = ['pageTitle' => 'Tambah Brand'];
        require __DIR__ . '/../views/admin/brands/create.php';
    }

    public function store() {
        $brand = new Brand();
        
        $data = [
            'name' => $_POST['name'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        $brand->create($data);
        $_SESSION['toast_message'] = 'Brand berhasil ditambahkan!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/brands');
        
    }

    public function edit($id) {
        $brandModel = new Brand();
        $brand = $brandModel->find($id);

        $data = [
            'brand' => $brand,
            'pageTitle' => 'Edit Brand'
        ];
        require __DIR__ . '/../views/admin/brands/edit.php';
    }

    public function update($id) {
        $brand = new Brand();
        
        $data = [
            'name' => $_POST['name'],
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $brand->update($id, $data);
        $_SESSION['toast_message'] = 'Brand berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/brands');
        
    }

    public function delete($id) {
        $brand = new Brand();
        $brand->delete($id);
        
        $_SESSION['toast_message'] = 'Brand berhasil dihapus!';
        $_SESSION['toast_type'] = 'success';
        $this->json(['success' => true]);
    }
}
