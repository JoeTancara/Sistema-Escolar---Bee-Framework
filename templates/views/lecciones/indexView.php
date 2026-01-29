<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4 ">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold  text-primary"><?php echo $d->title; ?>

        </h6>
    </div>
    <div class="card-body">
        <a href="<?php echo 'reportl'; ?>" class="btn btn-sml btn-success confirmar" style="border-radius:15px;">GENERAR PDF</a>
        <hr>
        <?php if (!empty($d->lecciones->rows)) : ?>
            <ul class="list-group">
                <li class="list-group-item  bg-gradient-info text-white">
                    <div class="row">
                        <div class="col-xl-1">
                        </div>
                        <div class="col-xl-3 text-white">
                            TITULO DE LA LECCIÓN
                        </div>
                        <div class="col-xl-2 text-white text-center ">
                            VIDEO
                        </div>
                        <div class="col-xl-2 text-white text-center">
                            ESTADO
                        </div>
                        <div class="col-xl-2 text-white text-center">
                            FECHA MAXIMA
                        </div>
                        <div class="col-xl-2 text-white text-center">
                            ACCIÓN
                        </div>
                    </div>
                </li>
                <?php foreach ($d->lecciones->rows as $l) : ?>
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-xl-1 text-center">
                                <a href="<?php echo sprintf('lecciones/ver/%s', $l->id); ?>">
                                    <img src="<?php echo get_image('play.png') ?>" alt="<?php echo $l->titulo; ?>" class="img-fluid" style="width: 100px">
                                </a>
                            </div>
                            <div class="col-xl-3 text-center">
                                <span class="text-dark"><?php echo add_ellipsis($l->titulo, 100); ?></span>
                                <small class="d-block text-muted"><?php echo sprintf('<strong>%s</strong> / %s', $l->profesor, $l->materia); ?></small>
                            </div>
                            <div class="col-xl-2 text-center">
                                <?php if (!empty($l->video)) : ?>
                                    <span class="badge badge-pull badge-success"><i class="fas fa-video"></i> Tiene video</span>
                                <?php else : ?>
                                    <span class="badge badge-pull badge-danger"><i class="fas fa-video"></i> No tiene video</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-xl-2 text-center">
                                <span class="text-dark"><?php echo format_estado_leccion($l->status); ?></span>
                            </div>
                            <div class="col-xl-2 text-center">
                                <span class="text-dark "><?php echo format_date($l->fecha_disponible); ?></span>
                            </div>

                            <div class="col-xl-2 text-center">
                                    <a class="btn btn-success btn-sm" href="<?php echo sprintf('lecciones/ver/%s', $l->id); ?>" style="border-radius:15px;">VER TAREA</a>
                                    <a class="btn btn-danger btn-sm confirmar" href="<?php echo buildURL('lecciones/borrar/%s', $l->id); ?>" style="border-radius:15px;">BORRAR</a>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php echo $d->lecciones->pagination; ?>
        <?php else : ?>

            <div class="py-5 text-center">
                <img src="<?php echo get_image('lapiz.png'); ?>" alt="no hay registros" style="width:350px">
                <p class="text-muted">No hay lecciones disponibles.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>