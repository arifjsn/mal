<?php
namespace Controllers;

use Models\Technician;

class TechnicianController extends Controller {
    public function index() {
        $technician = new Technician();
        $technicians = $technician->all();
        $pageTitle = 'Manajemen Technician';
        
        require __DIR__ . '/../views/admin/technicians/index.php';
    }

    public function create() {
        $data = ['pageTitle' => 'Tambah Technician'];
        require __DIR__ . '/../views/admin/technicians/create.php';
    }

    public function store() {
        $technician = new Technician();
        
        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $technician->create($data);
        $_SESSION['toast_message'] = 'Technician berhasil ditambahkan!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/technicians');
        
    }

    public function edit($id) {
        $technicianModel = new Technician();
        $technician = $technicianModel->find($id);

        $data = [
            'technician' => $technician,
            'pageTitle' => 'Edit Technician'
        ];
        require __DIR__ . '/../views/admin/technicians/edit.php';
    }

    public function update($id) {
        $technician = new Technician();
        
        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $technician->update($id, $data);
        $_SESSION['toast_message'] = 'Technician berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/technicians');
        
    }

    public function delete($id) {
        $technician = new Technician();
        $technician->delete($id);
        
        $_SESSION['toast_message'] = 'Technician berhasil dihapus!';
        $_SESSION['toast_type'] = 'success';
        $this->json(['success' => true]);
    }
}
