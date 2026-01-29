    <li class="nav-item <?php echo $slug === 'admin' ? 'active' : null; ?> ">
        <a class="nav-link" href="admin">
            <i class="fas fa-fw fa-user-lock"></i>
            <span>Administración</span></a>
    </li>
    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?php echo $slug === 'dashboard' ? 'active' : null; ?>">
        <a class="nav-link" href="dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Menu
    </div>

    <!-- Nav Item - Profesores -->
    <li class="nav-item <?php echo $slug === 'profesores' ? 'active' : null; ?>">
        <a class="nav-link " href="profesores">
            <i class="fas fa-fw fa-users"></i>
            <span>Profesores</span></a>

        <!-- Nav Item - Alumnos -->
    <li class="nav-item <?php echo $slug === 'alumnos' ? 'active' : null; ?>">
        <a class="nav-link " href="alumnos">
            <i class="fas fa-fw fa-book-reader"></i>
            <span>Alumnos</span></a>
    </li>

    <!-- Nav Item - Materias -->
    <li class="nav-item <?php echo $slug === 'materias' ? 'active' : null; ?>">
        <a class="nav-link" href="materias">
            <i class="fas fa-fw fa-book"></i>
            <span>Materias</span></a>
    </li>
    <!-- Nav Item - Cursos -->
    <li class="nav-item <?php echo $slug === 'cursos' ? 'active' : null; ?>">
        <a class="nav-link" href="cursos">
            <i class="fas fa-fw fa-graduation-cap"></i>
            <span>Cursos</span></a>
    </li>

    <!-- Nav Item - Lecciones -->
    <li class="nav-item <?php echo $slug === 'lecciones' ? 'active' : null; ?>">
        <a class="nav-link" href="lecciones">
            <i class="fas fa-fw fa-chalkboard-teacher"></i>
            <span>Lecciones</span></a>
    </li>
    <!-- Nav Item - Notas -->
    <li class="nav-item <?php echo $slug === 'p_trimestre' ? 'active' : null; ?>">
        <a class="nav-link" href="p_trimestre">
            <i class="fas fa-pencil-alt"></i>
            <span>Primer Trimestre</span></a>
    </li>
    <!-- Nav Item - Notas -->
    <li class="nav-item <?php echo $slug === 's_trimestre' ? 'active' : null; ?>">
        <a class="nav-link" href="s_trimestre">
            <i class="fas fa-pencil-alt"></i>
            <span>Segundo Trimestre</span></a>
    </li>
    <!-- Nav Item - Notas -->
    <li class="nav-item <?php echo $slug === 't_trimestre' ? 'active' : null; ?>">
        <a class="nav-link" href="t_trimestre">
            <i class="fas fa-pencil-alt"></i>
            <span>Tercer Trimestre</span></a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>