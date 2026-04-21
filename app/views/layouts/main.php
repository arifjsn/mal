<!DOCTYPE html>
<html lang="id" data-bs-theme="light" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Dashboard' ?> - MAL</title>

    <!-- Favicon -->
    <?php
    $baseUrl = (defined('BASE_PATH') ? BASE_PATH : '') . '/public/assets/favicon/';
    ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $baseUrl ?>apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $baseUrl ?>favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $baseUrl ?>favicon-16x16.png">
    <link rel="manifest" href="<?= $baseUrl ?>site.webmanifest">
    <link rel="shortcut icon" href="<?= $baseUrl ?>favicon.ico">
    <link rel="icon" type="image/x-icon" href="<?= $baseUrl ?>favicon.ico">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AdminLTE v4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc7/dist/css/adminlte.min.css">
    <!-- Bootstrap Select -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <script>
        window.BASE_PATH = '<?= defined('BASE_PATH') ? BASE_PATH : '' ?>';
        window.BASE_URL = '<?= defined('BASE_URL') ? BASE_URL : '' ?>';
    </script>

    <style>
        /* Custom Styles - Maroon Dark Sidebar & Navbar Theme */
        :root {
            --sidebar-dark: #3E0703;
            --sidebar-medium: #660B05;
            --sidebar-light: #8C1007;
            --sidebar-accent: #FFF0C4;
            
            /* Override Bootstrap pagination colors */
            --bs-pagination-active-bg: #8C1007 !important;
            --bs-pagination-active-border-color: #660B05 !important;
            --bs-pagination-bg: #fff !important;
            --bs-pagination-border-color: #8C1007 !important;
            --bs-pagination-color: #3E0703 !important;
            --bs-pagination-hover-bg: linear-gradient(135deg, #8C1007 0%, #660B05 100%) !important;
            --bs-pagination-hover-border-color: #8C1007 !important;
            --bs-pagination-hover-color: #FFF0C4 !important;
        }
        
        /* App Sidebar */
        .app-sidebar.bg-primary {
            background: linear-gradient(180deg, var(--sidebar-medium) 0%, var(--sidebar-dark) 100%) !important;
        }
        
        .sidebar-brand {
            border-bottom: 1px solid rgba(255,240,196,0.15);
            background: rgba(0,0,0,0.2);
        }

        .sidebar-brand i {
            color: var(--sidebar-accent) !important;
        }

        .brand-text {
            color: var(--sidebar-accent) !important;
            font-weight: 400;
        }
        
        .sidebar-menu .nav-link {
            color: rgba(255,240,196,0.75);
        }
        
        .sidebar-menu .nav-link:hover {
            color: var(--sidebar-accent);
            background: linear-gradient(90deg, var(--sidebar-light) 0%, transparent 100%);
        }
        
        .sidebar-menu .nav-link.active {
            background: linear-gradient(90deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            color: var(--sidebar-accent) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .sidebar-menu .nav-icon {
            color: rgba(255,240,196,0.7);
        }
        
        .sidebar-menu .nav-link.active .nav-icon {
            color: var(--sidebar-accent);
        }
        
        .user-panel {
            border-bottom: 1px solid rgba(255,240,196,0.15);
            background: rgba(0,0,0,0.15);
            padding: 0.75rem 1rem !important;
        }

        .user-panel .image {
            flex-shrink: 0;
            margin-right: 0.75rem !important;
        }

        .user-panel .image i {
            color: var(--sidebar-accent) !important;
            margin-left: 0.25rem;
        }

        .user-panel .info a {
            color: var(--sidebar-accent) !important;
        }

        .user-panel .info a:hover {
            color: #fff !important;
        }
        
        /* Sidebar scrollbar */
        .app-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .app-sidebar::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.2);
        }
        .app-sidebar::-webkit-scrollbar-thumb {
            background: var(--sidebar-light);
            border-radius: 3px;
        }
        .app-sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--sidebar-accent);
        }
        
        .sidebar-menu .nav-link.active {
            background-color: transparent !important;
        }
        
        /* App Navbar/Header */
        .app-header.bg-body-secondary {
            background: linear-gradient(90deg, var(--sidebar-dark) 0%, var(--sidebar-medium) 100%) !important;
            border-bottom: 2px solid var(--sidebar-light);
        }
        
        .app-header .nav-link {
            color: rgba(255,240,196,0.85) !important;
        }
        
        .app-header .nav-link:hover {
            color: var(--sidebar-accent) !important;
            background-color: rgba(255,240,196,0.1);
        }
        
        .app-header .nav-link i {
            color: var(--sidebar-accent);
        }
        
        .app-header .btn-primary {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%);
            border-color: var(--sidebar-light);
            color: var(--sidebar-accent) !important;
        }
        
        .app-header .btn-primary:hover {
            background: linear-gradient(135deg, var(--sidebar-medium) 0%, var(--sidebar-light) 100%);
            border-color: var(--sidebar-accent);
            color: #fff !important;
        }
        
        .app-header .dropdown-menu {
            border: 1px solid rgba(140,16,7,0.3);
            box-shadow: 0 4px 8px rgba(62,7,3,0.3);
        }
        
        .app-header .dropdown-header {
            color: var(--sidebar-dark);
            font-weight: 600;
        }
        
        .app-header .dropdown-item {
            color: #333;
        }
        
        .app-header .dropdown-item:hover {
            background-color: var(--sidebar-light);
            color: var(--sidebar-accent);
        }
        
        .app-header .dropdown-item.text-danger {
            color: #dc3545 !important;
        }
        
        .app-header .dropdown-item.text-danger:hover {
            background-color: #dc3545 !important;
            color: #fff !important;
        }
        
        .app-header .dropdown-divider {
            border-color: rgba(140,16,7,0.2);
        }
        
        .app-sidebar {
            z-index: 1038;
            transition: transform 0.3s ease-in-out, margin-left 0.3s ease-in-out;
        }
        
        .sidebar-expand-lg .app-sidebar {
            width: 250px;
        }
        
        /* When sidebar is collapsed */
        .sidebar-collapse .app-sidebar {
            margin-left: -250px;
        }

        /* Main content - no margin */
        .app-main {
            transition: margin-left 0.3s ease-in-out;
            margin-left: 0 !important;
            background: #EAE9E9;
        }

        .app-header {
            z-index: 1037;
        }
        
        /* Mobile Bottom Navigation */
        @media (max-width: 767.98px) {
            /* Hide hamburger menu on mobile - using bottom nav instead */
            .app-header .nav-link[data-lte-toggle="sidebar"] {
                display: none !important;
            }
            
            .app-header {
                position: fixed !important;
                bottom: 0 !important;
                top: auto !important;
                left: 0 !important;
                right: 0 !important;
                z-index: 1036 !important;
                background: linear-gradient(90deg, var(--sidebar-dark) 0%, var(--sidebar-medium) 100%) !important;
                box-shadow: 0 -2px 10px rgba(0,0,0,0.2) !important;
                min-height: 60px !important;
            }
            
            /* Mobile bottom nav container */
            .mobile-bottom-nav {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-around !important;
                align-items: center !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .mobile-bottom-nav .nav-item {
                flex: 0 0 auto !important;
                text-align: center !important;
                margin: 0 !important;
                padding: 0.25rem !important;
            }
            
            .mobile-bottom-nav .nav-link {
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                padding: 0.25rem !important;
                color: rgba(255,240,196,0.8) !important;
                min-width: 50px !important;
            }
            
            .mobile-bottom-nav .nav-link:hover,
            .mobile-bottom-nav .nav-link.active {
                color: var(--sidebar-accent) !important;
            }
            
            .mobile-bottom-nav .nav-link i {
                font-size: 1.25rem !important;
                margin-bottom: 0.15rem !important;
            }
            
            .mobile-bottom-nav .nav-link span {
                font-size: 0.65rem !important;
                white-space: nowrap !important;
                line-height: 1.2 !important;
            }
            
            /* Hide desktop nav on mobile */
            .app-header .d-none.d-md-flex {
                display: none !important;
            }
            
            /* Hide Tambah Laptop button on mobile */
            .app-header .btn-primary {
                display: none !important;
            }
            
            /* Adjust content wrapper for bottom nav */
            .app-wrapper {
                padding-bottom: 70px !important;
            }
            
            /* Hide footer on mobile */
            .app-footer {
                display: none !important;
            }
        }
        
        /* Desktop: Hide bottom nav styles */
        @media (min-width: 768px) {
            .app-header {
                bottom: auto !important;
            }

            .app-wrapper {
                padding-bottom: 0 !important;
            }

            /* Hide mobile bottom nav on desktop */
            .mobile-bottom-nav {
                display: none !important;
            }
        }

        /* Footer Styling */
        .app-footer {
            background: #fff;
            padding: 1rem;
            border-top: 1px solid #dee2e6;
        }

        .app-footer a {
            color: var(--sidebar-light) !important;
            text-decoration: none;
            font-weight: 600;
        }

        .app-footer a:hover {
            color: var(--sidebar-dark) !important;
            text-decoration: underline;
        }

        /* Fix dropdown in navbar */
        .navbar .dropdown-menu {
            position: absolute;
        }
        
        /* Bootstrap Select */
        .bootstrap-select {
            display: block !important;
            width: 100% !important;
        }
        .bootstrap-select .dropdown-toggle {
            border: 1px solid #dee2e6 !important;
            background-color: #fff !important;
            border-radius: 0.375rem !important;
            padding: 0.375rem 2.25rem 0.375rem 0.75rem !important;
            height: calc(1.5em + 0.75rem + 2px) !important;
        }
        .form-group .bootstrap-select,
        .form-group .form-control {
            margin-bottom: 1rem !important;
        }
        .form-label {
            display: block !important;
            margin-bottom: 0.5rem !important;
        }
        
        /* Dashboard Cards - Maroon Theme */
        .small-box {
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(62,7,3,0.15);
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }
        
        .small-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1rem rgba(62,7,3,0.25);
        }
        
        .small-box.bg-primary {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
        }
        
        .small-box.bg-success {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%) !important;
        }
        
        .small-box.bg-warning {
            background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%) !important;
        }
        
        .small-box.bg-danger {
            background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%) !important;
        }
        
        .small-box.bg-info {
            background: linear-gradient(135deg, #0dcaf0 0%, #0aa2c0 100%) !important;
        }
        
        .small-box h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--sidebar-accent);
        }
        
        .small-box p {
            color: rgba(255,240,196,0.9);
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .small-box .icon {
            color: rgba(255,240,196,0.3);
            font-size: 5rem;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .small-box .small-box-footer {
            background: rgba(0,0,0,0.2);
            color: var(--sidebar-accent);
            padding: 0.5rem 1rem;
            display: block;
            text-align: center;
            text-decoration: none;
            transition: background 0.2s;
        }
        
        .small-box .small-box-footer:hover {
            background: rgba(255,240,196,0.2);
            color: #fff;
        }
        
        /* Card Styling */
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(62,7,3,0.1);
            border-radius: 0.5rem;
        }
        
        .card-header {
            background: linear-gradient(90deg, var(--sidebar-medium) 0%, var(--sidebar-dark) 100%);
            color: var(--sidebar-accent);
            border-bottom: 2px solid var(--sidebar-light);
            padding: 1rem 1.25rem;
            font-weight: 600;
        }
        
        .card-header .card-title {
            color: var(--sidebar-accent);
            margin: 0;
            font-size: 1.1rem;
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        .card-footer {
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 1rem 1.25rem;
        }
        
        /* Table Styling */
        .table thead th {
            background: linear-gradient(90deg, rgba(102,11,5,0.1) 0%, rgba(62,7,3,0.05) 100%);
            color: var(--sidebar-dark);
            font-weight: 600;
            border-bottom: 2px solid var(--sidebar-light);
        }
        
        .table tbody tr:hover {
            background-color: rgba(255,240,196,0.1);
        }
        
        .table tbody tr:nth-child(even) {
            background-color: rgba(0,0,0,0.02);
        }
        
        .table tbody tr:nth-child(odd) {
            background-color: rgba(0,0,0,0.01);
        }
        
        .table code {
            background: linear-gradient(135deg, rgba(140,16,7,0.1) 0%, rgba(62,7,3,0.05) 100%);
            color: var(--sidebar-dark);
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.9em;
        }
        
        .text-muted {
            color: #6c757d !important;
        }
        
        /* Info Boxes */
        .info-box {
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(62,7,3,0.1);
            background: #fff;
            margin-bottom: 1rem;
        }
        
        .info-box-icon {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%);
            color: var(--sidebar-accent);
        }
        
        .info-box-content {
            color: #333;
        }
        
        .info-box-text {
            color: #6c757d;
            font-size: 0.875rem;
            text-transform: uppercase;
        }
        
        .info-box-number {
            color: var(--sidebar-dark);
            font-weight: 700;
            font-size: 1.25rem;
        }
        
        /* Button Styling - Maroon Theme */
        .btn-primary {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            border-color: var(--sidebar-light) !important;
            color: var(--sidebar-accent) !important;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--sidebar-medium) 0%, var(--sidebar-light) 100%) !important;
            border-color: var(--sidebar-accent) !important;
            color: #fff !important;
        }
        
        .btn-primary:active,
        .btn-primary:focus {
            background: var(--sidebar-dark) !important;
            border-color: var(--sidebar-light) !important;
        }
        
        .btn-outline-primary {
            color: var(--sidebar-light);
            border-color: var(--sidebar-light);
        }
        
        .btn-outline-primary:hover {
            background: var(--sidebar-light);
            border-color: var(--sidebar-dark);
            color: var(--sidebar-accent);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            border-color: #198754;
            color: #fff;
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #146c43 0%, #0f5132 100%);
            border-color: #0f5132;
            color: #fff;
        }
        
        .btn-info {
            background: linear-gradient(135deg, #0dcaf0 0%, #0aa2c0 100%);
            border-color: #0dcaf0;
            color: #fff;
        }
        
        .btn-info:hover {
            background: linear-gradient(135deg, #0aa2c0 0%, #08839a 100%);
            border-color: #08839a;
            color: #fff;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
            border-color: #ffc107;
            color: #000;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #ffb300 0%, #ff9800 100%);
            border-color: #ff9800;
            color: #000;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
            border-color: #dc3545;
            color: #fff;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #b02a37 0%, #9a2530 100%);
            border-color: #9a2530;
            color: #fff;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border-color: #6c757d;
            color: #fff;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268 0%, #495057 100%);
            border-color: #495057;
            color: #fff;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .btn-group .btn {
            margin: 0 1px;
        }
        
        .btn-group .btn:first-child {
            margin-left: 0;
        }
        
        .btn-group .btn:last-child {
            margin-right: 0;
        }
        
        /* Badge Styling */
        .badge-primary {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%);
            color: var(--sidebar-accent);
        }
        
        .badge-success {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: #fff;
        }
        
        .badge-warning {
            background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
            color: #000;
        }
        
        .badge-info {
            background: linear-gradient(135deg, #0dcaf0 0%, #0aa2c0 100%);
            color: #fff;
        }
        
        .badge-danger {
            background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
            color: #fff;
        }
        
        /* Breadcrumb Link Styling */
        .breadcrumb-item {
            color: #6c757d;
        }
        
        .breadcrumb-item a {
            color: var(--sidebar-light);
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .breadcrumb-item a:hover {
            color: var(--sidebar-dark);
            text-decoration: underline;
        }
        
        .breadcrumb-item.active {
            color: #333;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            color: #6c757d;
        }
        
        .app-content-header {
            background: #EAE9E9;
        }
        
        /* Hide breadcrumb on mobile */
        @media (max-width: 767.98px) {
            .app-content-header .breadcrumb {
                display: none !important;
            }
        }
        
        /* Form Controls */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--sidebar-light);
            box-shadow: 0 0 0 0.25rem rgba(140,16,7,0.25);
        }
        
        .form-control:disabled,
        .form-control[readonly] {
            background-color: #f8f9fa;
        }
        
        /* Input Group */
        .input-group-text {
            background: linear-gradient(135deg, rgba(140,16,7,0.1) 0%, rgba(62,7,3,0.05) 100%);
            border-color: var(--sidebar-light);
            color: var(--sidebar-dark);
        }
        
        /* Close Button */
        .btn-close {
            filter: none;
        }

        /* Skeleton Loading */
        .skeleton-loader {
            padding: 20px;
            text-align: center;
        }

        .skeleton-spinner {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 4px solid rgba(140, 16, 7, 0.2);
            border-radius: 50%;
            border-top-color: #8C1007;
            animation: skeleton-spin 1s linear infinite;
        }

        .skeleton-text {
            height: 16px;
            width: 100%;
            margin-top: 10px;
            border-radius: 4px;
            background: linear-gradient(90deg, rgba(140,16,7,0.1) 25%, rgba(140,16,7,0.2) 50%, rgba(140,16,7,0.1) 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s ease-in-out infinite;
        }

        @keyframes skeleton-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* DataTables Responsive Fix */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Hide default DataTables processing indicator content */
        .dataTables_wrapper .dataTables_processing {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
        
        .dataTables_wrapper .dataTables_processing > * {
            display: none;
        }
        
        /* Show our custom skeleton */
        .dataTables_wrapper .dataTables_processing::before {
            content: '';
            display: block;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            height: 150px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
        }
        
        .dataTables_wrapper .dataTables_processing::after {
            content: '';
            display: block;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            margin-top: 20px;
            border: 4px solid rgba(140, 16, 7, 0.2);
            border-radius: 50%;
            border-top-color: #8C1007;
            animation: skeleton-spin 1s linear infinite;
            z-index: 9999;
        }
        
        @keyframes skeleton-spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        .dataTables_wrapper {
            width: 100%;
            max-width: 100%;
        }
        
        .dataTables_wrapper .row {
            margin: 0;
            width: 100%;
        }
        
        .dataTables_wrapper .col-md-6 {
            padding: 0.5rem;
            width: 50%;
        }
        
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            width: 100%;
            box-sizing: border-box;
        }
        
        .dataTables_wrapper table {
            width: 100% !important;
            max-width: 100%;
        }
        
        /* DataTables Pagination - Maroon Theme */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--sidebar-dark) !important;
            background: #fff !important;
            background-color: #fff !important;
            border: 1px solid var(--sidebar-light) !important;
            border-color: var(--sidebar-light) !important;
            box-shadow: none !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover * {
            color: var(--sidebar-accent) !important;
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            background-color: var(--sidebar-light) !important;
            border-color: var(--sidebar-light) !important;
            box-shadow: none !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current *,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover * {
            color: var(--sidebar-accent) !important;
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            background-color: var(--sidebar-light) !important;
            border-color: var(--sidebar-dark) !important;
            box-shadow: none !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
            color: #999 !important;
            background: #fff !important;
            background-color: #fff !important;
            border: 1px solid #dee2e6 !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:active {
            box-shadow: inset 0 3px 5px rgba(0,0,0,0.2) !important;
        }
        
        /* Override Bootstrap 5 pagination - remove ALL blue */
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            background-color: var(--sidebar-light) !important;
            border-color: var(--sidebar-dark) !important;
            color: var(--sidebar-accent) !important;
        }
        
        .pagination .page-item .page-link {
            background: #fff !important;
            background-color: #fff !important;
            border: 1px solid var(--sidebar-light) !important;
            border-color: var(--sidebar-light) !important;
            color: var(--sidebar-dark) !important;
        }
        
        .pagination .page-item .page-link:hover {
            background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%) !important;
            background-color: var(--sidebar-light) !important;
            border-color: var(--sidebar-light) !important;
            color: var(--sidebar-accent) !important;
        }
        
        /* Force text color inside paginate buttons - remove all blue links */
        .dataTables_wrapper .dataTables_paginate span a,
        .dataTables_wrapper .dataTables_paginate a,
        .dataTables_wrapper .dataTables_paginate .paginate_button > * {
            color: inherit !important;
            text-decoration: none !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current a,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover a {
            color: var(--sidebar-accent) !important;
        }
        
        /* Override any default DataTables blue */
        .dataTables_wrapper .dataTables_paginate .paginate_button:not(.disabled):not(.current):not(:hover) {
            background: #fff !important;
            background-color: #fff !important;
            border-color: var(--sidebar-light) !important;
        }
        
        /* DataTables Length Dropdown */
        .dataTables_wrapper .dataTables_length select {
            color: var(--sidebar-dark);
            border: 1px solid var(--sidebar-light);
            background-color: #fff;
        }
        
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: var(--sidebar-light);
            box-shadow: 0 0 0 0.25rem rgba(140,16,7,0.25);
        }
        
        /* DataTables Search Input */
        .dataTables_wrapper .dataTables_filter input {
            color: var(--sidebar-dark);
            border: 1px solid var(--sidebar-light);
            background-color: #fff;
        }
        
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--sidebar-light);
            box-shadow: 0 0 0 0.25rem rgba(140,16,7,0.25);
        }
        
        /* DataTables Info Text */
        .dataTables_wrapper .dataTables_info {
            color: var(--sidebar-dark);
        }
        
        /* DataTables Mobile Responsive */
        @media (max-width: 767.98px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                float: none !important;
                width: 100% !important;
                text-align: left !important;
                margin-bottom: 0.5rem !important;
            }
            
            .dataTables_wrapper .dataTables_length {
                display: none !important;
            }
            
            .dataTables_wrapper .dataTables_filter {
                display: block !important;
            }
            
            .dataTables_wrapper .dataTables_filter label {
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important;
            }
            
            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                margin-left: 0 !important;
                margin-top: 0.5rem !important;
            }
            
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                float: none !important;
                width: 100% !important;
                text-align: center !important;
            }
            
            .dataTables_wrapper .dataTables_info {
                margin-bottom: 0.5rem !important;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                margin: 2px !important;
            }
        }
        
        /* Card table fix */
        .card .table-responsive {
            border-radius: 0.375rem;
            width: 100%;
        }
        
        /* Force table to recalculate on sidebar toggle */
        body.sidebar-collapse .app-main,
        body:not(.sidebar-collapse) .app-main {
            transition: margin-left 0.3s ease-in-out;
        }
        
        /* Ensure tables don't overflow on sidebar toggle */
        @media (max-width: 991.98px) {
            .app-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="sidebar-expand-lg">
<div class="app-wrapper">
    <!-- Main Header -->
    <nav class="app-header navbar navbar-expand bg-body-secondary shadow-sm">
        <div class="container-fluid">
            <!-- Desktop Navigation (Top Bar) -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <!-- Mobile Navigation (Bottom Bar) -->
            <ul class="navbar-nav w-100 justify-content-between mobile-bottom-nav">
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <!-- Admin Mobile Menu -->
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/admin/dashboard" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/admin/laptops" class="nav-link">
                            <i class="fas fa-laptop"></i>
                            <span>Laptop</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/admin/mobile-menu" class="nav-link">
                            <i class="fas fa-bars"></i>
                            <span>Menu</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/profile" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/logout" class="nav-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
                <?php else: ?>
                    <!-- User Mobile Menu -->
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/user/dashboard" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/user/laptops" class="nav-link">
                            <i class="fas fa-laptop"></i>
                            <span>Laptop</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/profile" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE_PATH ?>/logout" class="nav-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto d-none d-md-flex">
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= BASE_PATH ?>/admin/laptops/create" class="btn btn-primary me-3">
                        <i class="fas fa-plus"></i> Tambah Laptop
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item dropdown">
                    <a class="nav-link" data-bs-toggle="dropdown" href="#">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? 'Pengguna') ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <span class="dropdown-header">
                            <?php
                            $auth = new \Auth();
                            $auth->check();
                            echo ($_SESSION['user_role'] ?? '') === 'admin' ? 'Administrator' : 'Pengguna';
                            ?>
                        </span>
                        <div class="dropdown-divider"></div>
                        <a href="<?= BASE_PATH ?>/profile" class="dropdown-item">
                            <i class="fas fa-user me-2"></i> Profil Saya
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= BASE_PATH ?>/logout" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Keluar
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
    <!-- /.app-header -->

    <!-- App Sidebar -->
    <aside class="app-sidebar bg-primary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= BASE_PATH ?>/admin/dashboard" class="brand-link">
                <i class="fas fa-laptop-code me-2"></i>
                <span class="brand-text fw-light">MAL</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <!-- User Panel -->
            <div class="user-panel d-flex align-items-center pb-3 mb-3">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x"></i>
                </div>
                <div class="info ms-3">
                    <a href="<?= BASE_PATH ?>/profile" class="d-block text-white">
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Pengguna') ?>
                    </a>
                    <span class="text-white-50" style="font-size: 0.875rem;">
                        <?php
                        $auth = new \Auth();
                        $auth->check();
                        echo ($_SESSION['user_role'] ?? '') === 'admin' ? 'Administrator' : 'Pengguna';
                        ?>
                    </span>
                </div>
            </div>
            
            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/dashboard" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Beranda</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/laptops" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/laptops') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-laptop"></i>
                                <p>Laptop</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/clients" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/clients') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Klien</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/brands" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/brands') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-tag"></i>
                                <p>Merk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/models" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/models') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-mobile-alt"></i>
                                <p>Model</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/office-types" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/office-types') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-file-word"></i>
                                <p>Tipe Office</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/technicians" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/technicians') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-tools"></i>
                                <p>Teknisi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/users" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>Pengguna</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/backup" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/backup') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-database"></i>
                                <p>Backup DB</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/admin/share-links" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/share-links') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-link"></i>
                                <p>Share Link</p>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/user/dashboard" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/user/dashboard') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Beranda</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_PATH ?>/user/laptops" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/user/laptops') !== false ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-laptop"></i>
                                <p>Laptop Saya</p>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </aside>
    <!-- /.app-sidebar -->

    <!-- App Main -->
    <main class="app-main">
        <!-- Content Header -->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?= $pageTitle ?? 'Dashboard' ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/admin/dashboard">Home</a></li>
                            <li class="breadcrumb-item active"><?= $pageTitle ?? 'Dashboard' ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="app-content">
            <div class="container-fluid">
                <?= $content ?? '' ?>
            </div>
        </section>
    </main>
    <!-- /.app-main -->

    <!-- App Footer -->
    <footer class="app-footer border-top bg-body-tertiary">
        <div class="float-end d-none d-sm-inline"></div>
        <strong>Hak Cipta &copy; 2026 <a href="#">MAL</a>.</strong> Hak Cipta Dilindungi.
    </footer>
    <!-- /.app-footer -->
</div>
<!-- /.app-wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap Select -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.0/js/responsive.bootstrap5.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- QRCode.js -->
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<script>
// Initialize global filter variables for laptops page
window.dateFilter = null;
window.klienFilter = '';
window.merkFilter = '';
window.teknisiFilter = '';

// Sidebar Toggle Script
$(document).ready(function() {
    const $body = $('body');
    
    // Restore sidebar state from localStorage
    const savedState = localStorage.getItem('sidebar_collapsed');
    if (savedState === 'true') {
        $body.addClass('sidebar-collapse');
    }
    
    // Sidebar toggle click handler - Only on desktop
    if ($(window).width() >= 768) {
        $('[data-lte-toggle="sidebar"]').on('click', function(e) {
            e.preventDefault();

            $body.toggleClass('sidebar-collapse');

            const isCollapsed = $body.hasClass('sidebar-collapse');
            localStorage.setItem('sidebar_collapsed', isCollapsed);

            console.log('Sidebar collapsed:', isCollapsed);

            // Trigger DataTables redraw after sidebar transition
            setTimeout(function() {
                $.each($.fn.dataTable.tables(), function(i, tableNode) {
                    var $table = $(tableNode);
                    var api = $table.DataTable();
                    $table.closest('.dataTables_wrapper').css('width', '100%');
                    api.columns.adjust().responsive.recalc();
                });
                $(window).trigger('resize');
            }, 350);
        });
    }
    
    // Initialize DataTables with proper width
    $('.datatable').each(function() {
        var $table = $(this);
        var tableId = $table.attr('id');
        
        // Skip if already initialized
        if ($.fn.DataTable.isDataTable(this)) {
            return;
        }
        
        // Skip empty tables
        if ($table.find('thead tr').length === 0 || $table.find('tbody tr').length === 0) {
            return;
        }
        
        // Skip if only one column (empty data message)
        var bodyCols = $table.find('tbody tr:first td').length;
        if (bodyCols === 1) {
            return;
        }
        
        try {
            // Custom filter function for date and text filters
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    // Get filter values from window object (global)
                    var dateFilter = window.dateFilter || null;
                    var klienFilter = window.klienFilter || '';
                    var merkFilter = window.merkFilter || '';
                    var teknisiFilter = window.teknisiFilter || '';
                    
                    // Get column data
                    var tanggal = data[1] || '';
                    var klien = data[2] || '';
                    var merk = data[3] || '';
                    var teknisi = data[8] || '';
                    
                    // Filter by date (format: dd MMM Y -> Y-m-dd)
                    if (dateFilter) {
                        var dateParts = tanggal.split(' ');
                        var months = {
                            'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04',
                            'Mei': '05', 'Jun': '06', 'Jul': '07', 'Agu': '08',
                            'Sep': '09', 'Okt': '10', 'Nov': '11', 'Des': '12'
                        };
                        var day = dateParts[0];
                        var month = months[dateParts[1]];
                        var year = dateParts[2];
                        var rowDate = year + '-' + month + '-' + (day.length === 1 ? '0' + day : day);
                        
                        if (rowDate !== dateFilter) {
                            return false;
                        }
                    }
                    
                    // Filter by klien
                    if (klienFilter && klien.toLowerCase().indexOf(klienFilter.toLowerCase()) === -1) {
                        return false;
                    }
                    
                    // Filter by merk
                    if (merkFilter && merk.toLowerCase().indexOf(merkFilter.toLowerCase()) === -1) {
                        return false;
                    }
                    
                    // Filter by teknisi
                    if (teknisiFilter && teknisi.toLowerCase().indexOf(teknisiFilter.toLowerCase()) === -1) {
                        return false;
                    }
                    
                    return true;
                }
            );
            
            $table.DataTable({
                responsive: true,
                pageLength: 10,
                autoWidth: false,
                scrollX: false,
                language: {
                    search: "<i class='fas fa-search'></i> Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Tidak ada data",
                    paginate: {
                        first: "&laquo;",
                        last: "&raquo;",
                        next: "&rsaquo;",
                        previous: "&lsaquo;"
                    },
                    processing: "Memproses...",
                    loadingRecords: "Memuat data..."
                },
                drawCallback: function() {
                    // Ensure wrapper has full width
                    $(this).closest('.dataTables_wrapper').css({
                        'width': '100%',
                        'max-width': '100%'
                    });
                },
                initComplete: function() {
                    // Force full width on init
                    $(this).closest('.dataTables_wrapper').css({
                        'width': '100%',
                        'max-width': '100%'
                    });
                }
            });
        } catch (e) {
            console.log('DataTables init error:', e);
        }
    });
    
    // Force DataTables width recalculation on window resize
    var resizeTimeout;
    $(window).on('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            $.each($.fn.dataTable.tables(), function(i, table) {
                $(table).DataTable().columns.adjust().responsive.recalc();
            });
        }, 200);
    });
});
</script>

<script>
// SweetAlert2 Toast Configuration
const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});

// Show toast on page load
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($flash_message)): ?>
    var messageType = '<?= $flash_type ?>';
    var messageText = '<?= addslashes($flash_message) ?>';

    Toast.fire({
        icon: messageType,
        title: messageText
    });
    <?php endif; ?>
});

// All jQuery code must wait for document ready
jQuery(document).ready(function($) {
    // Check if selectpicker already initialized to prevent duplicates
    $('.selectpicker').each(function() {
        var $select = $(this);
        if (!$select.hasClass('selectpicker-initialized')) {
            $select.selectpicker({
                noneSelectedText: 'Pilih...',
                liveSearch: true,
                liveSearchPlaceholder: 'Cari...',
                style: 'btn-light',
                size: 'auto'
            });
            $select.addClass('selectpicker-initialized');
        }
    });
    
    // Force maroon theme on DataTables pagination - AGGRESSIVE APPROACH
    function applyMaroonPagination() {
        $('.dataTables_wrapper .dataTables_paginate .paginate_button').each(function() {
            var $btn = $(this);
            
            // Remove any blue background/color completely
            $btn.css({
                'background': '#fff !important',
                'background-color': '#fff !important',
                'border': '1px solid #8C1007 !important',
                'border-color': '#8C1007 !important',
                'color': '#3E0703 !important',
                'box-shadow': 'none !important',
                'text-decoration': 'none !important'
            });
            
            // Force style on child elements too
            $btn.find('*').css({
                'color': '#3E0703 !important',
                'background': 'transparent !important'
            });
            
            // Current/active button
            if ($btn.hasClass('current')) {
                $btn.css({
                    'background': 'linear-gradient(135deg, #8C1007 0%, #660B05 100%) !important',
                    'background-color': '#8C1007 !important',
                    'border-color': '#660B05 !important',
                    'color': '#FFF0C4 !important'
                });
                $btn.find('*').css('color', '#FFF0C4 !important');
            }
            
            // Disabled button
            if ($btn.hasClass('disabled')) {
                $btn.css({
                    'background': '#f8f9fa !important',
                    'border-color': '#dee2e6 !important',
                    'color': '#999 !important'
                });
            }
        });
    }
    
    // Apply immediately
    applyMaroonPagination();
    
    // Apply after DataTables events
    $(document).on('draw.dt page.dt', function() {
        setTimeout(applyMaroonPagination, 10);
        setTimeout(applyMaroonPagination, 100);
    });
    
    // Use MutationObserver to watch for DOM changes
    var observer = new MutationObserver(function(mutations) {
        applyMaroonPagination();
    });
    
    // Start observing after a short delay
    setTimeout(function() {
        var paginateEl = $('.dataTables_wrapper .dataTables_paginate')[0];
        if (paginateEl) {
            observer.observe(paginateEl, {
                childList: true,
                subtree: true,
                attributes: true,
                attributeFilter: ['class', 'style']
            });
        }
    }, 500);
    
    // Also use setInterval as backup
    setInterval(applyMaroonPagination, 500);
    
    // Handle hover with CSS class instead of inline
    $(document).on('mouseenter', '.dataTables_wrapper .dataTables_paginate .paginate_button:not(.current):not(.disabled)', function() {
        $(this).css({
            'background': 'linear-gradient(135deg, #8C1007 0%, #660B05 100%) !important',
            'border-color': '#8C1007 !important',
            'color': '#FFF0C4 !important'
        }).find('*').css('color', '#FFF0C4 !important');
    });
    
    $(document).on('mouseleave', '.dataTables_wrapper .dataTables_paginate .paginate_button:not(.current):not(.disabled)', function() {
        $(this).css({
            'background': '#fff !important',
            'border-color': '#8C1007 !important',
            'color': '#3E0703 !important'
        }).find('*').css('color', '#3E0703 !important');
    });
});

function confirmDelete(url, itemName) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: itemName + ' akan dihapus secara permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        Toast.fire({
                            icon: 'success',
                            title: itemName + ' berhasil dihapus'
                        });

                        setTimeout(function() {
                            var $deleteBtn = $('[onclick*="' + url + '"]');
                            var $row = $deleteBtn.closest('tr');
                            if ($row.length) {
                                $row.fadeOut(300, function() {
                                    $(this).remove();
                                    var table = $('.datatable').DataTable();
                                    if (table) {
                                        table.rows().invalidate();
                                    }
                                });
                            }
                        }, 500);
                    }
                },
                error: function() {
                    Toast.fire({
                        icon: 'error',
                        title: 'Gagal menghapus data'
                    });
                }
            });
        }
    });
};
</script>
</body>
</html>
