<?php require_once INCLUDES.'inc_header.php'; ?>
  <div class="row ">
    <div class="col-xl-6">
      <div class="card shadow mb-4">
        <a href="#admin_panel" class="d-block card-header py-3" data-toggle="collapse"
        role="button" aria-expanded="true" aria-controls="admin_panel">
        <h6 class="m-0 font-weight-bold text-dark ">Reinciar Sistema</h6>
        </a>

        <div class="collapse show" id="admin-panel">
          <div class="card-body">
            <p>Todos los registros de la base de datos se borraran, asi podras vaciar todo y empezar un nuevo año escolar.  </p>
            <form id="reiniciar_sistema_form" method="post">
              <?php echo insert_inputs(); ?>
              <button class="btn btn-danger" type="submit"><i class="fas fa-database da-da"></i> Reiniciar Base de Datos</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php require_once INCLUDES.'inc_footer.php'; ?>