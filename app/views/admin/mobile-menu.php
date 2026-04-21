<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-mobile-alt me-2"></i>Menu Mobile</h3>
        <div class="card-tools">
            <button onclick="history.back()" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/clients" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="menu-title">Klien</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/brands" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div class="menu-title">Merk</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/models" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="menu-title">Model</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/office-types" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-file-word"></i>
                    </div>
                    <div class="menu-title">Tipe Office</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/technicians" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="menu-title">Teknisi</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/users" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="menu-title">Pengguna</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/backup" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="menu-title">Backup DB</div>
                </a>
            </div>
            
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <a href="<?= BASE_PATH ?>/admin/share-links" class="menu-card">
                    <div class="menu-icon">
                        <i class="fas fa-link"></i>
                    </div>
                    <div class="menu-title">Share Link</div>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .menu-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem 1rem;
        background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.9) 100%);
        border: 2px solid rgba(140,16,7,0.2);
        border-radius: 0.75rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        min-height: 120px;
    }
    
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(140,16,7,0.3);
        border-color: var(--sidebar-light);
        background: linear-gradient(135deg, rgba(140,16,7,0.05) 0%, rgba(62,7,3,0.02) 100%);
    }
    
    .menu-card:active {
        transform: translateY(-2px);
    }
    
    .menu-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--sidebar-light) 0%, var(--sidebar-medium) 100%);
        border-radius: 50%;
        margin-bottom: 0.75rem;
        box-shadow: 0 4px 10px rgba(140,16,7,0.3);
    }
    
    .menu-icon i {
        font-size: 1.75rem;
        color: var(--sidebar-accent);
    }
    
    .menu-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--sidebar-dark);
        text-align: center;
        margin: 0;
    }
    
    .menu-card:hover .menu-title {
        color: var(--sidebar-light);
    }
    
    /* Mobile optimization */
    @media (max-width: 767.98px) {
        .menu-card {
            padding: 1.25rem 0.75rem;
            min-height: 110px;
        }
        
        .menu-icon {
            width: 50px;
            height: 50px;
        }
        
        .menu-icon i {
            font-size: 1.5rem;
        }
        
        .menu-title {
            font-size: 0.8rem;
        }
    }
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>
