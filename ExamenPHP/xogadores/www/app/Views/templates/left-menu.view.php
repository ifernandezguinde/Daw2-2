<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="<?php echo $_ENV['host.folder'] ?>"
               class="nav-link <?php echo $_SERVER['REQUEST_URI'] === $_ENV['host.folder'] . 'inicio' ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-th"></i>
                <p>
                    Inicio
                </p>
            </a>
        </li>
        <!-- Add icons to the links using the .nav-icon class
           with font-awesome or any other icon font library -->
        <li class="nav-item <?php echo (in_array(
            strtok($_SERVER['REQUEST_URI'] ?? '/', '?'),
            [
                        $_ENV['host.folder'] . 'demo-xogadores',
                        $_ENV['host.folder'] . 'xogadores',
                ]
            )
        )
                               ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                    Panel de control
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="<?php echo $_ENV['host.folder'] ?>xogadores"
                       class="nav-link <?php echo strtok($_SERVER['REQUEST_URI'] ?? '/', '?') === $_ENV['host.folder'] . 'xogadores' ? 'active' : ''; ?>">
                        <i class="fas fa-basketball-ball nav-icon"></i>
                        <p>Xogadores</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo $_ENV['host.folder'] ?>demo-xogadores"
                       class="nav-link <?php echo strtok($_SERVER['REQUEST_URI'] ?? '/', '?') === $_ENV['host.folder'] . 'demo-xogadores' ? 'active' : ''; ?>">
                        <i class="fas fa-basketball-ball nav-icon"></i>
                        <p>Demo Xogadores</p>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<!-- /.sidebar-menu -->