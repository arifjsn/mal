<?php
namespace Controllers;

use Models\Laptop;
use Models\Client;
use Models\Technician;

class AdminDashboardController extends Controller {
    public function index() {
        $laptop = new Laptop();
        $client = new Client();
        $technician = new Technician();

        $totalLaptops = $laptop->count();
        $totalClients = $client->count();
        $totalTechnicians = $technician->count();
        $recentLaptops = array_slice($laptop->getAllWithRelations(), 0, 5);
        $pageTitle = 'Dashboard';

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function mobileMenu() {
        $pageTitle = 'Menu Mobile';
        require __DIR__ . '/../views/admin/mobile-menu.php';
    }
}
