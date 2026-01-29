<li class="nav-item <?php echo $slug === 'dashboard' ? 'active' : null; ?>">
    <a class="nav-link" href="dashboard">
        <i class="fas fa-fa fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
</li>
<!--barra divisora -->
<hr class="sidebar-divider">
<!-- Heading -->
<div class="sidebar-heading">
Menu
</div>
<!-- Nan item leccion-->
<li class="nav-item <?php echo $slug === 'alumno-lecciones' ? 'active' : null; ?>">
    <a class="nav-link" href="alumno/lecciones">
        <i class="fas fa-fa fa-chalkboard-teacher"></i>
        <span>Lecciones</span>
    </a>
</li>
<!-- Nan item Curso-->
<li class="nav-item <?php echo $slug === 'alumno-curso' ? 'active' : null; ?>">
    <a class="nav-link" href="alumno/curso">
        <i class="fas fa-fa fa-user"></i>
        <span>Curso</span>
    </a>
</li>
<!-- Nan item Notas-->
<!-- <li class="nav-item <?php echo $slug === 'alumno-notas' ? 'active' : null; ?>">
    <a class="nav-link" href="alumno/notas">
        <i class="fas fa-pencil-alt"></i>
        <span>Notas</span>
    </a>
</li> -->
<!--barra divisora-->
<hr class="sidebar-divider d-none d-md-block">
<!-- sidebar toogle -->
<div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
</div>