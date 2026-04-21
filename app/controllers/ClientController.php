<?php
namespace Controllers;

use Models\Client;

class ClientController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $client = new Client();
        $clients = $client->getWithCount();
        $pageTitle = 'Manajemen Client';
        
        require __DIR__ . '/../views/admin/clients/index.php';
    }

    public function create() {
        $pageTitle = 'Tambah Client';
        require __DIR__ . '/../views/admin/clients/create.php';
    }

    public function store() {
        $client = new Client();

        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'address' => $_POST['address'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $client->create($data);
        $_SESSION['toast_message'] = 'Client berhasil ditambahkan!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/clients');
        
    }

    public function edit($id) {
        $clientModel = new Client();
        $client = $clientModel->find($id);

        $pageTitle = 'Edit Client';
        require __DIR__ . '/../views/admin/clients/edit.php';
    }

    public function update($id) {
        $client = new Client();

        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? null,
            'phone' => $_POST['phone'] ?? null,
            'address' => $_POST['address'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $client->update($id, $data);
        $_SESSION['toast_message'] = 'Client berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/clients');
        
    }

    public function delete($id) {
        $client = new Client();
        $client->delete($id);

        $this->json(['success' => true]);
    }
}
