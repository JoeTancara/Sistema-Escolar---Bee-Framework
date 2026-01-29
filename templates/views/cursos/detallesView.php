<?php require_once INCLUDES . 'inc_header.php'; ?>
<div class="row">
    <!--INFORMACION DEL CURSO -->
    <div class="col-xl-4 col-md-6 col-12">
        <!-- Collapsable Card Example -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#curso_data" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_data">
                <h6 class="m-0 font-weight-bold text-primary">Informacion General</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="curso_data">
                <div class="card-body">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control disabled" id="nombre" name="nombre" value="<?php echo $d->c->nombre; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="descripcion">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" cols="10" rows="5" class="form-control disabled" disabled><?php echo $d->c->descripcion; ?></textarea>
                    </div>
                    <div class="form_group">
                        <label for="descripcion">Horario de Clases:</label>
                        <?php if ($d->c->horario !== null) : ?>
                            <?php if (is_file(UPLOADS . $d->c->horario)) : ?>
                                <a href="<?php echo UPLOADED . $d->c->horario; ?>" data-lightbox="Horario" title="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>">
                                    <img src="<?php echo UPLOADED . $d->c->horario; ?>" alt="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>" class="img-fluid img-thumbnail">
                                </a>
                            <?php else : ?>
                                <a href="<?php echo get_image('broken.png'); ?>" data-lightbox="Horario" title="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>">
                                    <img src="<?php echo get_image('broken.png'); ?>" alt="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>" class="img-fluid img-thumbnail">
                                </a>
                                <p class="text-muted"><?php echo sprintf('El archivo <b>%s</b> no existe o esta dañado.') ?></p>
                            <?php endif; ?>
                        <?php else : ?>
                            <p>No hay un horario definido para este curso.</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!--ALUMNOS -->
    <div class="col-xl-4 col-md-6 col-12">
        <!-- Collapsable Card Example -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#curso_alumnos" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_alumnos">
                <h6 class="m-0 font-weight-bold text-primary">Alumnos Inscritos</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="curso_alumnos">
                <div class="card-body">
                    <?php if (!empty($d->c->alumnos)) : ?>
                        <ul class="list-group">
                            <?php foreach ($d->c->alumnos as $a) : ?>
                                <li class="list-group-item">

                                    <div class="btn-group float-right">
                                        <a class="btn btn-success btn-sm" href="<?php echo sprintf('mailto:%s?subject=[%s] - Mensaje de  %s para %s', $a->email, get_sitename(), get_user('nombre_completo'), $a->nombre_completo); ?>"><i class="fas fa-envelope"></i></a>
                                    </div>
                                    <b><?php echo $a->nombre_completo; ?></b></a>
                                    <br>
                                    <?php echo  format_estado_usuario($a->status); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <div class="text-center py-5">
                            <img src="<?php echo get_image('tarea.png'); ?>" alt="No hay registros. " class="img-fluid" style="width: 200px;">
                            <p class="text-muted">No hay alumnos incritos a este curso</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!--MATERIAS Y PROFESORES -->
    <div class="col-xl-4 col-md-6 col-12">
        <!-- Collapsable Card Example -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#curso_materias" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_materias">
                <h6 class="m-0 font-weight-bold text-primary">Materias</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="curso_materias">
                <div class="card-body">
                    <?php if (!empty($d->c->materias)) : ?>
                        <ul class="list-group">
                            <?php foreach ($d->c->materias as $m) : ?>
                                <li class="list-group-item">
                                    <a href="<?php echo sprintf('cursos/materia/%s', $m->id_materia); ?>" ><?php echo $m->materia; ?></a>
                                    <div class="btn-group float-rigth">
                                    <a class="btn btn-success btn-sm" style="border-radius:10px;" href="<?php echo buildURL('lecciones/agregar',['id_materia'=> $m->id_materia], false, false); ?>"  >AGREGAR LECCIÓN</i></a>
                                    <a class="btn btn-info btn-sm" style="border-radius:10px;" href="<?php echo sprintf('cursos/materia/%s', $m->id_materia); ?>" > VER LECCIÓN</i></a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <div class="text-center py-5">
                            <img src="<?php echo get_image('tarea.png') ?>" alt="No hay registros. " class="img-fluid" style="width:200px">
                            <p class="text-muted">No hay materias asignadas.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>