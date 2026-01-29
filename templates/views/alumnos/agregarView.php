<?php require_once INCLUDES . 'inc_header.php'; ?>
<div class="row">
    <div class="col-xl-6 col-md-6 col-12">
        <!-- Collapsable Card Example -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#alumno_data" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="alumno_data">
                <h6 class="m-0 font-weight-bold text-primary"> <?php echo $d->title; ?></h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="alumno_data">
                <div class="card-body">
                    <form action="alumnos/post_agregar" method="post">
                        <?php echo insert_inputs(); ?>
                        <div class="form-group">
                            <label for="nombres">Nombres:</label>
                            <input type="text" pattern="[a-zA-Z]{1-30}" class="form-control"  id="nombres" name="nombres" placeholder="Ingrese el nombre completo, solo se permite letras." required>
                        </div>

                        <div class="form-group">
                            <label for="nombre">Apellidos:</label>
                            <input type="text" pattern="[a-zA-Z]{1-30}" class="form-control" id="apellidos" name="apellidos" placeholder="Ingrese sus apellidos, solo se permite letras." required>
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electronico:</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Ingrese un correo valido.">
                        </div>

                        <div class="form-group">
                            <label for="telefono">Telefono:</label>
                            <input  pattern="[0-9]{1-12}" type="text" class="form-control" id="telefono" name="telefono" placeholder="Ingrese un número de telefono valido.">
                        </div>
                        <div class="form-group">
                            <label for="ci">CI:</label>
                            <input type="text" class="form-control" id="ci" pattern="{1-11}"name="ci" placeholder="Ingrese su CI con la estención más.">
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña:</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Conseña tiene que ser mayor a 8 caracteres.">
                        </div>

                        <div class="form-group">
                            <label for="conf_password">Confirmar Contraseña:</label>
                            <input type="password" class="form-control" id="conf_password" name="conf_password" placeholder="Conseña tiene que ser mayor a 8 caracteres.">
                        </div>
                        <hr>
                        <br>
                        <?php if (!empty($d->cursos)): ?>
                            <div class="form-group">
                                <label for="id_curso">Curso:</label>
                                <select name="id_curso" id="id_curso" class="form-control">
                                    <?php foreach($d->cursos as $c):?>
                                        <?php echo sprintf('<option value="%s">%s</option>', $c->id, $c->nombre);?>
                                    <?php endforeach;?>
                                </select>
                            </div>
                        <?php else : ?>
                            <div class="form-group">
                                <label for="id_curso">Curso:</label>
                                <div class="alert alert-danger">No hay cursos registrados.</div>
                            </div>
                        <?php endif; ?>
                        <br>
                        <button class="btn btn-success" type="submit" <?php echo empty($d->cursos)? 'disable' : null; ?>>Agregar Alumno</button>
                    </formid_>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>