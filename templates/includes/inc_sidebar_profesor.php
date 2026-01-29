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
<li class="nav-item <?php echo $slug === 'cursos' ? 'active' : null; ?>">
    <a class="nav-link " href="cursos/asignados">
        <i class="fas fa-fw fa-users"></i>
        <span>Cursos</span></a>
</li>
<!-- Nav Item - materias -->
<li class="nav-item <?php echo $slug === 'materias' ? 'active' : null; ?>">
    <a class="nav-link" href="materias/asignadas">
        <i class="fas fa-book"></i>
        <span>Materias</span></a>
</li>

<!-- Nav Item - Notas -->
<li class="nav-item <?php echo $slug === 'primer_trimestre' ? 'active' : null; ?>">
    <a class="nav-link" href="primer_trimestre/index">
        <i class="fas fa-pencil-alt"></i>
        <span>Primer Trimestre</span></a>
</li>
<!-- Nav Item - Notas -->
<li class="nav-item <?php echo $slug === 'segundo_trimestre' ? 'active' : null; ?>">
    <a class="nav-link" href="segundo_trimestre/index">
        <i class="fas fa-pencil-alt"></i>
        <span>Segundo Trimestre</span></a>
</li>
<!-- Nav Item - Notas -->
<li class="nav-item <?php echo $slug === 'tercer_trimestre' ? 'active' : null; ?>">
    <a class="nav-link" href="tercer_trimestre/index">
        <i class="fas fa-pencil-alt"></i>
        <span>Tercer Trimestre</span></a>
</li>



<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">

<!-- Sidebar Toggler (Sidebar) -->
<div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
</div>

<!-- Sidebar Message
<div class="sidebar-card d-none d-lg-flex">
    <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
    <p class="text-center mb-2"><strong>SB Admin Pro</strong> is packed with premium features, components, and more!</p>
    <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
</div> -->