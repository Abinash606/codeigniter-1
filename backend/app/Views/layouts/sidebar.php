<div class="sidebar d-flex flex-column p-4">
    <a href="<?= base_url('dashboard') ?>" class="d-flex align-items-center mb-5 text-white text-decoration-none">
        <i class="fa-solid fa-layer-group fa-2x me-3 text-primary"></i>
        <span class="fs-4 fw-bold">AdminPanel</span>
    </a>

    <ul class="nav nav-pills flex-column mb-auto">
        <li>
            <a href="<?= base_url('dashboard') ?>" class="nav-link active">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= base_url('users') ?>" class="nav-link">
                <i class="fa-solid fa-users"></i> Users
            </a>
        </li>
    </ul>

    <div class="mt-auto">
        <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>