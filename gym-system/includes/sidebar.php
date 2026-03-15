<nav id="sidebar">
    <div class="sidebar-header">
        <h3 class="fw-bold">GymSystem</h3>
        <div class="d-flex align-items-center mt-3">
            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                <i class="fas fa-user text-white"></i>
            </div>
            <div class="ms-3">
                <h6 class="mb-0 text-white"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></h6>
                <small class="text-muted">Administrator</small>
            </div>
        </div>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">
            <a href="/haadi/gym-system/dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="<?php echo ($currentPage == 'members') ? 'active' : ''; ?>">
            <a href="/haadi/gym-system/members/index.php">
                <i class="fas fa-users"></i> Members
            </a>
        </li>
        <li class="<?php echo ($currentPage == 'plans') ? 'active' : ''; ?>">
            <a href="/haadi/gym-system/plans/index.php">
                <i class="fas fa-clipboard-list"></i> Membership Plans
            </a>
        </li>
        <li class="<?php echo ($currentPage == 'trainers') ? 'active' : ''; ?>">
            <a href="/haadi/gym-system/trainers/index.php">
                <i class="fas fa-dumbbell"></i> Trainers
            </a>
        </li>
        <li class="<?php echo ($currentPage == 'payments') ? 'active' : ''; ?>">
            <a href="/haadi/gym-system/payments/index.php">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
        </li>
        <li class="<?php echo ($currentPage == 'settings') ? 'active' : ''; ?>">
            <a href="/haadi/gym-system/settings/profile.php">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li>
            <a href="/haadi/gym-system/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>
