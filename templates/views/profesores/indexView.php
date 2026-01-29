<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title; ?></h6>
	</div>

	<div class="card-body">
		<?php if (!empty($d->profesores->rows)) : ?>
			<div class="table-responsive">
			<a href="<?php echo 'report'; ?>" class="btn btn-sml btn-success confirmar" style="border-radius:15px;">GENERAR PDF</a>
				<hr>
				<table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
					<thead class="table-dark  bg-gradient-info text-white">
						<tr>
							<th width="5%">#</th>
							<th class="text-center">PROFESORES</th>
							<th class="text-center">CORREO ELECTRONICO</th>
							<th class="text-center">CI</th>
							<th class="text-center">STATUS</th>
							<th  class="text-center"width="15%">ACCIÓN</th>
						</tr>
					</thead>

					<tbody>
						<?php foreach ($d->profesores->rows as $p) : ?>
							<tr>
								<td><?php echo sprintf('<a href="profesores/ver/%s">%s</a>', $p->numero, $p->numero); ?></td>
								<td><?php echo empty($p->nombre_completo) ? 'sin nombre' : add_ellipsis($p->nombre_completo, 50); ?></td>
								<td><?php echo empty($p->email) ? 'Sin correo electronico': $p->email; ?></td>
								<td><?php echo empty($p->ci) ? 'Sin CI': $p->ci; ?></td>
								<td><?php echo format_estado_usuario($p->status); ?></td>
								<td>
										<a href="<?php echo 'profesores/ver/' .$p->numero; ?>" class="btn btn-sm btn-success"  style="border-radius:15px;">VER</a>
										<a href="<?php echo buildURL('profesores/borrar/' .$p->id); ?>" class="btn btn-sm btn-danger confirmar" style="border-radius:15px;">BORRAR</a>
									
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<?php echo $d->profesores->pagination; ?>
			</div>
		<?php else : ?>
			<div class="py-5 text-center">
				<img src="<?php echo IMAGES . 'libro.png'; ?>" alt="no hay registros" style="width:250px">
				<p class="text-muted">No hay registros en la base de datos.</p>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>