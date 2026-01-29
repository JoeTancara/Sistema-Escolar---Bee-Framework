<?php require_once INCLUDES . 'inc_header.php';
?>

<div class="row">
  <!--ALUMNOS -->
  <div class="col-xl-12 col-md-6 col-12">
    <!-- Collapsable Card Example -->
    <div class="card shadow mb-4">
      <!-- Card Header - Accordion -->
      <a href="#curso_alumnos" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_alumnos">
        <h6 class="m-0 font-weight-bold text-primary">Lista de Alumnos</h6>
      </a>
      <!-- Card Content - Collapse -->
      <div class="collapse show" id="curso_alumnos">
        <div class="card-body">
          <?php if (!empty($d->c->alumnos)) : ?>
            <ul class="list-group">
              <?php foreach ($d->c->alumnos as $a) : ?>
                <li class="list-group-item">
                  <div class="float-right">
                    <a class="btn btn-success btn-sm" href="<?php echo sprintf('mailto:%s?subject=[%s] - Hola %s', $a->email, get_sitename(), $a->nombre_completo); ?>"><i class="fas fa-envelope"></i></a>
                    <a href="<?php echo 'segundo_trimestre/notas/' . $a->id; ?>?a='<?php echo $a->id;?>'" class="btn btn-sm btn-info" style="border-radius:10px;">ASIGNAR NOTA</a>
                    <a href="<?php echo 'segundo_trimestre/editar/' . $a->id; ?>?a='<?php echo $a->id;?>'" class="btn btn-sm btn-danger" style="border-radius:10px;">EDITAR NOTA</a>
                  </div>
                   <b><?php echo $a->nombre_completo; ?></b>
                  <br>
                  <?php  echo format_estado_usuario($a->status); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <div class="text-center py-5">
              <img src="<?php echo get_image('tarea.png'); ?>" alt="No hay registros. " class="img-fluid" style="width: 200px;">
              <p class="text-muted">No no tienes alumnos inscritos</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

</div>


<?php require_once INCLUDES . 'inc_footer.php'; ?>