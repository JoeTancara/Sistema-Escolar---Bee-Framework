<?php require_once INCLUDES . 'inc_header.php'; ?>

<div class="row">
    <div class="col-12">
        <!-- DETALLES DE LA LECCION-->
        <div class="card shadow mb-4">
            <div class="card-header font-wight-bold text-primary"><?php echo sprintf('Lección:  / <b>%s</b>', $d->l->materia); ?>
            <?php if(is_admin(get_user_role())):?>
                <a href="lecciones" class="btn btn-primary btn-sm float-right"><i class="fas fa-undo"></i> Regresar</a>
            <?php else: ?>
                <a href="<?php echo sprintf('cursos/materia/%s', $d->l->id_materia); ?>" class="btn btn-primary float-right"><i class="fas fa-undo"></i> Regresar</a>
            <?php endif;?>    
            </div>
            <div class="card-body">
                <h2><strong>Lección</strong></h2>
            </div>
            <div class="card-footer">
                <?php echo format_estado_leccion($d->l->status); ?>
                <span class="float-right"><?php echo sprintf('Disponible hasta el <b>%s</b>.', format_date($d->l->fecha_disponible)); ?></span>
            </div>
        </div>

        <?php if (!empty($d->l->video)) : ?>
            <!-- Video de la Leccion -->
            <div class="card shadow mb-4">
                <div class="card-header font-weight-bold text-primary">Video Disponible</div>
                <div class="card-body">
                VIDEO DE LA LECCIÓN --> 
                <a href="<?php echo $d->l->video;?>">Clic aqui</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Contenido de la Leccion -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold text-primary">Contenido</div>            
            <div class="card-body" id="contenido">
               <div class="card-body">
                    <?php  echo nl2br($d->l->contenido);?>
               </div>
            </div>
        </div>   
    </div>
</div>
<?php require_once INCLUDES. 'inc_footer.php'; ?>