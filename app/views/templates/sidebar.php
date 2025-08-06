<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= BASEURL; ?>/dashboard">
        <div class="sidebar-brand-icon">
            <i class="fas fa-coins"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Koperasi App</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Dashboard') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Master Data -->
    <?php if ($_SESSION['level_id'] == 1): // Manajer ?>
    <div class="sidebar-heading">Master Data</div>

    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Customer') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/customer">
            <i class="fas fa-users"></i>
            <span>Customer</span>
        </a>
    </li>

    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Item') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/item">
            <i class="fas fa-box"></i>
            <span>Item</span>
        </a>
    </li>

    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Sales') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/sales">
            <i class="fas fa-file-invoice-dollar"></i>
            <span>Sales</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Menu Transaksi -->
    <?php if ($_SESSION['level_id'] == 2 || $_SESSION['level_id'] == 1): ?>
    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Transaction') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/transaction">
            <i class="fas fa-shopping-cart"></i>
            <span>Transaction</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- User Management -->
    <?php if ($_SESSION['level_id'] == 1): ?>
    <div class="sidebar-heading">Pengguna</div>

    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Petugas') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/user">
            <i class="fas fa-user-cog"></i>
            <span>Petugas</span>
        </a>
    </li>

    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Level') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/level">
            <i class="fas fa-layer-group"></i>
            <span>Level</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Pengaturan -->
    <?php if ($_SESSION['level_id'] == 1): ?>
    <div class="sidebar-heading">Pengaturan</div>

    <li class="nav-item <?= (isset($data['title']) && $data['title'] == 'Identitas') ? 'active' : ''; ?>">
        <a class="nav-link" href="<?= BASEURL; ?>/identitas">
            <i class="fas fa-building"></i>
            <span>Identitas</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Logout -->
    <li class="nav-item">
        <a class="nav-link" href="<?= BASEURL; ?>/auth/logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
