<?php
namespace Controllers;

use Models\OfficeType;

class OfficeTypeController extends Controller {
    public function index() {
        $officeType = new OfficeType();
        $officeTypes = $officeType->all();
        $pageTitle = 'Manajemen Office Type';
        
        require __DIR__ . '/../views/admin/office_types/index.php';
    }

    public function create() {
        $data = ['pageTitle' => 'Tambah Office Type'];
        require __DIR__ . '/../views/admin/office_types/create.php';
    }

    public function store() {
        $officeType = new OfficeType();
        
        $data = [
            'name' => $_POST['name'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        $officeType->create($data);
        $_SESSION['toast_message'] = 'Office Type berhasil ditambahkan!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/office-types');
        
    }

    public function edit($id) {
        $officeTypeModel = new OfficeType();
        $officeType = $officeTypeModel->find($id);

        $data = [
            'officeType' => $officeType,
            'pageTitle' => 'Edit Office Type'
        ];
        require __DIR__ . '/../views/admin/office_types/edit.php';
    }

    public function update($id) {
        $officeType = new OfficeType();
        
        $data = [
            'name' => $_POST['name'],
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $officeType->update($id, $data);
        $_SESSION['toast_message'] = 'Office Type berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/office-types');
        
    }

    public function delete($id) {
        $officeType = new OfficeType();
        $officeType->delete($id);
        
        $_SESSION['toast_message'] = 'Office Type berhasil dihapus!';
        $_SESSION['toast_type'] = 'success';
        $this->json(['success' => true]);
    }
}
