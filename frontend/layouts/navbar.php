<?php // frontend/layouts/navbar.php ?>
<nav class="topbar">
    <button class="btn btn-link sidebar-toggle d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><?= $pageTitle ?? 'Dashboard' ?></div>
    <div class="dropdown">
        <a href="#" class="user-info dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle"></i> <?= sanitize($u['nama']) ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= base_url('backend/auth/logout.php') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</nav>
