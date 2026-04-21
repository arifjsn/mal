<?php
namespace Controllers;

use Models\Laptop;
use Models\Client;
use Models\Brand;
use Models\ModelLaptop;
use Models\OfficeType;
use Models\Technician;

class LaptopController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/login');
            
        }
    }

    public function index() {
        $laptop = new Laptop();
        $laptops = $laptop->getAllWithRelations();
        $pageTitle = 'Manajemen Laptop';

        require __DIR__ . '/../views/admin/laptops/index.php';
    }

    /**
     * Server-side data for DataTables
     */
    public function data() {
        $laptop = new Laptop();
        
        // Get request parameters
        $request = $_GET;
        
        // Get data from model
        $response = $laptop->getForDataTable($request);
        
        // Return JSON response
        $this->json($response);
    }

    public function create() {
        $clients = (new Client())->all();
        $brands = (new Brand())->all();
        $models = (new ModelLaptop())->all();
        $officeTypes = (new OfficeType())->all();
        $technicians = (new Technician())->all();
        $inputDate = date('Y-m-d');
        $pageTitle = 'Tambah Laptop';
        
        require __DIR__ . '/../views/admin/laptops/create.php';
    }

    public function store() {
        $laptop = new Laptop();

        $data = [
            'input_date' => $_POST['input_date'] ?? date('Y-m-d'),
            'client_id' => $_POST['client_id'] ?? null,
            'brand_id' => $_POST['brand_id'] ?? null,
            'model_id' => $_POST['model_id'] ?? null,
            'serial_number' => $_POST['serial_number'] ?? '',
            'email' => $_POST['email'] ?? null,
            'password' => $_POST['password'] ?? null,
            'pin' => $_POST['pin'] ?? null,
            'email_verification' => $_POST['email_verification'] ?? null,
            'windows_license' => $_POST['windows_license'] ?? null,
            'windows_license_type' => in_array($_POST['windows_license_type'] ?? '', ['Home', 'Pro', 'Education', 'Enterprise']) ? $_POST['windows_license_type'] : 'Home',
            'office_license' => $_POST['office_license'] ?? null,
            'office_type_id' => $_POST['office_type_id'] ?? null,
            'technician_id' => $_POST['technician_id'] ?? null,
            'notes' => $_POST['notes'] ?? null,
            'share_enabled' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $laptopId = $laptop->create($data);
        
        // Generate and save share token immediately
        if ($laptopId) {
            $token = \Encryption::generateToken($laptopId);
            $laptop->update($laptopId, ['share_token' => $token]);
        }

        $_SESSION['toast_message'] = 'Laptop berhasil ditambahkan dan share link aktif!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/laptops');
        
    }

    public function edit($id) {
        $laptopModel = new Laptop();
        $laptop = $laptopModel->find($id);

        if (!$laptop) {
            $_SESSION['toast_message'] = 'Laptop tidak ditemukan';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/laptops');
            
        }

        $clients = (new Client())->all();
        $brands = (new Brand())->all();
        $models = (new ModelLaptop())->getByBrand($laptop['brand_id']);
        $officeTypes = (new OfficeType())->all();
        $technicians = (new Technician())->all();
        $pageTitle = 'Edit Laptop';
        
        require __DIR__ . '/../views/admin/laptops/edit.php';
    }

    public function show($id) {
        $laptopModel = new Laptop();
        $laptop = $laptopModel->find($id);

        if (!$laptop) {
            $_SESSION['toast_message'] = 'Laptop tidak ditemukan';
            $_SESSION['toast_type'] = 'error';
            $this->redirect('/admin/laptops');
            
        }

        $db = \Database::getInstance();
        
        // Get related data
        $client = $db->fetch("SELECT name FROM clients WHERE id = ?", [$laptop['client_id']]);
        $brand = $db->fetch("SELECT name FROM brands WHERE id = ?", [$laptop['brand_id']]);
        $model = $db->fetch("SELECT name FROM models WHERE id = ?", [$laptop['model_id']]);
        $officeType = $db->fetch("SELECT name FROM office_types WHERE id = ?", [$laptop['office_type_id']]);
        $technician = $db->fetch("SELECT * FROM technicians WHERE id = ?", [$laptop['technician_id']]);

        $data = [
            'laptop' => $laptop,
            'client' => $client,
            'brand' => $brand,
            'model' => $model,
            'officeType' => $officeType,
            'technician' => $technician,
            'pageTitle' => 'Detail Laptop'
        ];
        require __DIR__ . '/../views/admin/laptops/show.php';
        exit;
    }

    public function update($id) {
        $laptop = new Laptop();

        $data = [
            'input_date' => $_POST['input_date'] ?? date('Y-m-d'),
            'client_id' => $_POST['client_id'] ?? null,
            'brand_id' => $_POST['brand_id'] ?? null,
            'model_id' => $_POST['model_id'] ?? null,
            'serial_number' => $_POST['serial_number'] ?? '',
            'email' => $_POST['email'] ?? null,
            'password' => $_POST['password'] ?? null,
            'pin' => $_POST['pin'] ?? null,
            'email_verification' => $_POST['email_verification'] ?? null,
            'windows_license' => $_POST['windows_license'] ?? null,
            'windows_license_type' => in_array($_POST['windows_license_type'] ?? '', ['Home', 'Pro', 'Education', 'Enterprise']) ? $_POST['windows_license_type'] : 'Home',
            'office_license' => $_POST['office_license'] ?? null,
            'office_type_id' => $_POST['office_type_id'] ?? null,
            'technician_id' => $_POST['technician_id'] ?? null,
            'notes' => $_POST['notes'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $laptop->update($id, $data);
        $_SESSION['toast_message'] = 'Laptop berhasil diupdate!';
        $_SESSION['toast_type'] = 'success';
        $this->redirect('/admin/laptops');
        
    }

    public function delete($id) {
        $laptop = new Laptop();
        $laptop->delete($id);

        $this->json(['success' => true]);
    }

    public function getModelsByBrand($brandId) {
        $model = new ModelLaptop();
        $models = $model->getByBrand($brandId);
        $this->json($models);
    }

    public function generateShareToken($id) {
        $token = \Encryption::generateToken($id);
        $this->json([
            'success' => true,
            'token' => $token,
            'url' => '/public/laptops/' . $token
        ]);
    }
}
