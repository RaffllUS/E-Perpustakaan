<div class="border-right" id="sidebar-wrapper">
    <div class="sidebar-heading-top">
        <div class="d-flex align-items-center">
            <div class="logo-circle-placeholder me-2"></div>
            <span class="text-white fw-bold">Perpustakaan<br>Nama Sekolah</span>
        </div>
    </div>

    <div class="list-group list-group-flush mt-3">
        <a href="index.php" class="list-group-item list-group-item-action">
            <i class="bi bi-list me-2"></i> Dashboard
        </a>
        <a href="managebook.php" class="list-group-item list-group-item-action sidebar">
            <i class="bi bi-book me-2"></i> Book Management
        </a>
        <a href="usermanagement.php" class="list-group-item list-group-item-action">
            <i class="bi bi-person me-2"></i> User Management
        </a>
        <a href="ActivityLog.php" class="list-group-item list-group-item-action">
            <i class="bi bi-activity me-2"></i> Activity
        </a>
        <a href="fines.php" class="list-group-item list-group-item-action">
            <i class="bi bi-cash-coin me-2"></i> Fines
        </a>
        <a href="#" class="list-group-item list-group-item-action">
            <i class="bi bi-bar-chart me-2"></i> Reports
        </a>
        <a href="Settings.php" class="list-group-item list-group-item-action">
            <i class="bi bi-gear me-2"></i> Settings
        </a>
    </div>

    <div class="sidebar-admin-area">
        <div class="sidebar-dropdown-menu collapse" id="adminDropdownMenu">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none py-1">
                        <i class="bi bi-person-circle me-2"></i> View Profile
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none py-1">
                        <i class="bi bi-gear me-2"></i> Settings
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none py-1">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer-admin">
            <div class="d-flex align-items-center justify-content-between w-100" data-bs-toggle="collapse" data-bs-target="#adminDropdownMenu" aria-expanded="false" aria-controls="adminDropdownMenu">
                <div class="d-flex align-items-center">
                    <div class="admin-avatar-circle me-2"></div>
                    <div>
                        <div class="text-dark fw-bold">Admin Nama</div>
                        <small class="text-muted">Admin Perpustakaan</small>
                    </div>
                </div>
                <i class="bi bi-chevron-down text-dark collapse-icon"></i>
            </div>
        </div>
    </div>
</div>