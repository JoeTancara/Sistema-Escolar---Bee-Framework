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
                    <form action="alumnos/post_editar" method="post">
                        <?php echo insert_inputs(); ?>
                        <input type="hidden" name="id" value="<?php echo $d->a->id;?>" required>
                        <div class="form-group">
                            <label for="nombres">Nombres:</label>
                            <input pattern="[a-zA-Z]{1-30}" type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $d->a->nombres;?>" required>
                        </div>

                        <div class="form-group">
                            <label for="nombre">Apellidos:</label>
                            <input pattern="[a-zA-Z]{1-30}" type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $d->a->apellidos;?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electronico:</label>
                            <input  type="email" class="form-control" id="email" name="email" value="<?php echo $d->a->email;?>">
                        </div>

                        <div class="form-group">
                            <label for="telefono">Telefono:</label>
                            <input pattern="[0-9]{1-11}" type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $d->a->telefono;?>">
                        </div>
                        <div class="form-group">
                            <label for="ci">CI:</label>
                            <input type="text" pattern="{1-11}" class="form-control" id="ci" name="ci" value="<?php echo $d->a->ci;?>">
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
                        <?php if (!empty($d->cursos)) : ?>
                            <div class="form-group">
                                <label for="id_curso">Curso:</label>
                                <select name="id_curso" id="id_curso" class="form-control">
                                    <?php foreach($d->cursos as $c):?>
                                        <?php echo sprintf('<option value="%s" %s>%s</option>', $c->id,$c->id == $d->a->id_curso ? 'selected' : null, $c->nombre);?>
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
                        <button class="btn btn-success" type="submit" <?php echo empty($d->cursos)? 'disable' : null; ?>>Actualizar Alumno</button>
                    </formid_>
                </div>
            </div>
        </div>
    </div>
    
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>