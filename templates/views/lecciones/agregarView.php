<?php require_once INCLUDES.'inc_header.php'; ?>
<div class="row">
    <div class="col-xl-6">
    <!-- Collapsable Card Example -->
    <div class="card shadow mb-4">
        <!-- Card Header - Accordion -->
        <a href="#agregar_leccion" class="d-block card-header py-3" data-toggle="collapse"
            role="button" aria-expanded="true" aria-controls="agregar_leccion">
            <h6 class="m-0 font-weight-bold text-primary">Completa el formulario</h6>
        </a>
        <!-- Card Content - Collapse -->
        <div class="collapse show" id="agregar_leccion">
            <div class="card-body">
                <form action="lecciones/post_agregar" method="post">
                    <?php echo insert_inputs(); ?>
                    <input type="hidden" name="id_profesor" value="<?php echo $d->id_profesor; ?>">
                    
                    <?php if(!empty($d->materias_profesor)):?>
                        <div class="form-group">
                            <label for="id_materia">Materia</label>
                            <select name="id_materia" id="id_materia" class="form-control">
                                <?php foreach($d->materias_profesor AS $m): ?>
                                    <?php echo sprintf('<option value="%s" %s>%s</option>', $m->id, $d->id_materia == $m->id ? 'selected' : null, $m->nombre);?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else:?>
                        <div class="form-group">
                            <label for="id_materia">Materia</label>
                            <div class="alert alert-danger">No hay materias disponibles</div>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="titulo">Titulo de la lección</label>
                        <input type="text" name="titulo" id="titulo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="video">Video de la lección</label>
                        <input type="text" class="form-control" name="video" id="video" placeholder="Ejemplo: https://youtube.com">
                    </div>
                    <div class="form-group">
                        <label for="contenido">Contenido</label>
                        <textarea name="contenido" id="contenido"  cols="10" rows="5"  class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="status">Estado de la Lección</label>
                        <select  name="status" id="status" class="form-control">
                            <?php foreach(get_estados_lecciones() AS $e):?>
                                <?php echo sprintf('<option value="%s">%s</option>', $e[0], $e[1]);?>
                            <?php endforeach;?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fecha_inicial">Fecha Inicial</label>
                        <input type="date" name="fecha_inicial" id="fecha_inicial" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="fecha_max">Fecha Maxima</label>
                        <input type="date" name="fecha_max" id="fecha_max" class="form-control" required>
                    </div>
                    <button class="btn btn-success" type="submit">Guardar Lección</button>
                </form>
            </div>
        </div>
    </div>
    </div>
</div>
<?php require_once INCLUDES.'inc_footer.php'; ?>