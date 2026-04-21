<?php
/**
 * Application Routes
 */

$router = new Router();

// Public Routes (NO Authentication Required) - MUST BE FIRST
$router->get('/public/laptops/{token}', 'PublicController@show');

// Auth Routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

// Admin Routes
$router->get('/admin/dashboard', 'AdminDashboardController@index');
$router->get('/admin/mobile-menu', 'AdminDashboardController@mobileMenu');

// Backup & Restore
$router->get('/admin/backup', 'BackupController@index');
$router->get('/admin/backup/create', 'BackupController@create');
$router->get('/admin/backup/restore', 'BackupController@restore');
$router->get('/admin/backup/delete', 'BackupController@delete');
$router->get('/admin/backup/download/{filename}', 'BackupController@download');

// Share Link Management
$router->get('/admin/share-links', 'ShareLinkController@index');
$router->get('/admin/share-links/data', 'ShareLinkController@data');
$router->get('/admin/share-links/toggle/{id}', 'ShareLinkController@toggle');
$router->post('/admin/share-links/toggle/{id}', 'ShareLinkController@toggle');
$router->get('/admin/share-links/reset/{id}', 'ShareLinkController@reset');

// Laptop
$router->get('/admin/laptops', 'LaptopController@index');
$router->get('/admin/laptops/data', 'LaptopController@data');
$router->get('/admin/laptops/create', 'LaptopController@create');
$router->post('/admin/laptops', 'LaptopController@store');
$router->get('/admin/laptops/{id}', 'LaptopController@show');
$router->get('/admin/laptops/{id}/edit', 'LaptopController@edit');
$router->post('/admin/laptops/{id}', 'LaptopController@update');
$router->delete('/admin/laptops/{id}', 'LaptopController@delete');
$router->get('/admin/api/models/brand/{brandId}', 'LaptopController@getModelsByBrand');
$router->post('/admin/api/laptops/{id}/share-token', 'LaptopController@generateShareToken');

// Client
$router->get('/admin/clients', 'ClientController@index');
$router->get('/admin/clients/create', 'ClientController@create');
$router->post('/admin/clients', 'ClientController@store');
$router->get('/admin/clients/{id}/edit', 'ClientController@edit');
$router->post('/admin/clients/{id}', 'ClientController@update');
$router->delete('/admin/clients/{id}', 'ClientController@delete');

// Brand
$router->get('/admin/brands', 'BrandController@index');
$router->get('/admin/brands/create', 'BrandController@create');
$router->post('/admin/brands', 'BrandController@store');
$router->get('/admin/brands/{id}/edit', 'BrandController@edit');
$router->post('/admin/brands/{id}', 'BrandController@update');
$router->delete('/admin/brands/{id}', 'BrandController@delete');

// Models
$router->get('/admin/models', 'ModelController@index');
$router->get('/admin/models/create', 'ModelController@create');
$router->post('/admin/models', 'ModelController@store');
$router->get('/admin/models/{id}/edit', 'ModelController@edit');
$router->post('/admin/models/{id}', 'ModelController@update');
$router->delete('/admin/models/{id}', 'ModelController@delete');

// Office Types
$router->get('/admin/office-types', 'OfficeTypeController@index');
$router->get('/admin/office-types/create', 'OfficeTypeController@create');
$router->post('/admin/office-types', 'OfficeTypeController@store');
$router->get('/admin/office-types/{id}/edit', 'OfficeTypeController@edit');
$router->post('/admin/office-types/{id}', 'OfficeTypeController@update');
$router->delete('/admin/office-types/{id}', 'OfficeTypeController@delete');

// Technicians
$router->get('/admin/technicians', 'TechnicianController@index');
$router->get('/admin/technicians/create', 'TechnicianController@create');
$router->post('/admin/technicians', 'TechnicianController@store');
$router->get('/admin/technicians/{id}/edit', 'TechnicianController@edit');
$router->post('/admin/technicians/{id}', 'TechnicianController@update');
$router->delete('/admin/technicians/{id}', 'TechnicianController@delete');

// Users (Admin Only)
$router->get('/admin/users', 'UserManagementController@index');
$router->get('/admin/users/create', 'UserManagementController@create');
$router->post('/admin/users', 'UserManagementController@store');
$router->get('/admin/users/{id}/edit', 'UserManagementController@edit');
$router->post('/admin/users/{id}', 'UserManagementController@update');
$router->delete('/admin/users/{id}', 'UserManagementController@delete');

// Profile (All Logged In Users)
$router->get('/profile', 'ProfileController@index');
$router->get('/profile/edit', 'ProfileController@edit');
$router->post('/profile', 'ProfileController@update');
$router->get('/profile/change-password', 'ProfileController@changePassword');
$router->post('/profile/change-password', 'ProfileController@updatePassword');

// User Routes
$router->get('/user/dashboard', 'UserDashboardController@index');
$router->get('/user/laptops', 'UserDashboardController@laptops');
$router->get('/user/laptops/{id}', 'UserDashboardController@show');
$router->get('/user/laptops/{id}/print', 'UserDashboardController@print');

// Default
$router->get('/', function() {
    $url = (defined('BASE_URL') ? rtrim(BASE_URL, '/') : '') . '/login';
    header("Location: {$url}");
    exit;
});

return $router;
