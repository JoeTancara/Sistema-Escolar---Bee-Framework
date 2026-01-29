<?php require_once INCLUDES . 'inc_header.php'; ?>
<div class="row">
    <!--INFORMACION DEL CURSO -->
    <div class="col-xl-4 col-md-6 col-12">
        <!-- Collapsable Card Example -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#curso_data" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_data">
                <h6 class="m-0 font-weight-bold text-primary">Mi Curso</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="curso_data">
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label" for="nombre">Nombre:</label>
                        <strong class="d-blok"><?php echo $d->c->nombre; ?></strong>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="descripcion">Descripción:</label>
                        <strong class="d-blok"><?php echo $d->c->descripcion; ?></strong>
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
                <h6 class="m-0 font-weight-bold text-primary">Compañeros de Curso</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="curso_alumnos">
                <div class="card-body">
                    <?php if (!empty($d->c->alumnos)) : ?>
                        <ul class="list-group">
                            <?php foreach ($d->c->alumnos as $a) : ?>
                                <?php if ($a->id == get_user('id')) : ?>
                                    <li class="list-group-item">
                                        <b><?php echo sprintf('%s (Tú)', $a->nombre_completo); ?></b>
                                    </li>
                                <?php else : ?>
                                    <li class="list-group-item">
                                        <b><?php echo $a->nombre_completo; ?></b></a>
                                        <div class="btn-group float-right">
                                            <a class="btn btn-success btn-sm" href="<?php echo sprintf('mailto:%s?subject=[%s] - Mensaje de  %s para %s', $a->email, get_sitename(), get_user('nombre_completo'), $a->nombre_completo); ?>"><i class="fas fa-envelope"></i></a>
                                        </div>
                                        <br>
                                    </li>
                                <?php endif; ?>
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
                <h6 class="m-0 font-weight-bold text-primary">Mis Materias y Profesores</h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="curso_materias">
                <div class="card-body">
                    <?php if (!empty($d->c->materias)): ?>
                        <ul class="list-group">
                            <?php foreach ($d->c->materias as $m): ?>
                                <li class="list-group-item">
                                    <?php  echo sprintf('<b>%s</b> por <b>%s</b>', $m->materia, $m->profesor);?>
                                    <div class="btn-group float-rigth">
                                        <a class="btn btn-success btn-sm" href="<?php echo buildURL('alumno/lecciones', ['id_materia' => $m->id_materia, 'id_profesor' => $m->id_profesor], false, false); ?>"> <i class="fas fa-play-circle"></i></a>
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