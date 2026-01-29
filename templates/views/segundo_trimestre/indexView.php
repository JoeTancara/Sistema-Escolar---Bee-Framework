<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
  </div>
  <div class="card-body">
    <?php if (!empty($d->cursos->rows)) : ?>
      <div class="table-responsive">
        <table class="table table-bordered text-center table-hover" id="dataTable" width="100%" cellspacing="0">
          <thead class="bg-gradient-info text-white">
            <tr>
              <th width="5%">#</th>
              <th width="45%">CURSOS</th>
              <th>ACCIÓN</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($d->cursos->rows as $c) : ?>
              <tr>
                <td><?php echo sprintf('<a href="cursos/detalles/%s">%s</a>', $c->id, $c->numero); ?></td>
                <td><?php echo add_ellipsis($c->nombre, 50); ?></td>
                <td>
                  <a href="<?php echo 'segundo_trimestre/ver/' . $c->id; ?>?curso='<?php echo $c->id;?>'" class="btn btn-sm btn-success" style="border-radius:10px;">LISTA DE ALUMNOS</a>
                  <a href="<?php echo 'segundo_trimestre/lista_notas/' . $c->id; ?>?curso='<?php echo $c->id;?>'" class="btn btn-sm btn-info" style="border-radius:10px;">VER LISTA DE NOTAS</a>

                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php echo $d->cursos->pagination; ?>
      </div>
    <?php else : ?>
      <div class="py-5 text-center">
        <img src="<?php echo IMAGES . 'libro.png'; ?>" alt="no hay registros" style="width:250px">
        <p class="text-muted">No tienes cursos asignados.</p>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>