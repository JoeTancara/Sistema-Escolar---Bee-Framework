<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title; ?></h6>
	</div>
	<div class="card-body">
		<?php if (!empty($d->alumnos->rows)) : ?>
			<div class="table-responsive">
			<a href="<?php echo 'reporta'; ?>" class="btn btn-sml btn-success confirmar" style="border-radius:15px;">GENERAR PDF</a>
			<hr>
				<table class="table table-bordered table-hover " id="dataTable" width="100%" cellspacing="0">
					<thead class="table-dark bg-gradient-info text-white">
						<tr>
							<th width="5%">#</th>
							<th class="text-center">NOMBRE COMPLETO</th>
							<th class="text-center">CORREO ELECTRONICO</th>
							<th class="text-center">CI</th>
							<th class="text-center">STATUS</th>
							<th width="15%">ACCIÓN</th>
						</tr>
					</thead>

					<tbody>
						<?php foreach ($d->alumnos->rows as $a) : ?>
							<tr>
								<td><?php echo sprintf('<a href="alumnos/ver/%s">%s</a>', $a->id, $a->numero); ?></td>
								<td><?php echo empty($a->nombre_completo) ? 'sin nombre' : add_ellipsis($a->nombre_completo, 50); ?></td>
								<td><?php echo empty($a->email) ? 'Sin correo electronico' : $a->email; ?></td>
								<td><?php echo empty($a->ci) ? 'Sin CI' : $a->ci; ?></td>
								<td><?php echo format_estado_usuario($a->status); ?></td>
								<td>
									<div class="btn-group">
										<a href="<?php echo 'alumnos/ver/' .$a->id; ?>" class="btn btn-sm btn-success" style="border-radius:15px;">VER</a>
										<?php if ($a->status === 'suspendido') : ?>
											<button class="btn btn-info text-dark btn-sm remover_suspension_alumno" data-view="alumnos" data-id="<?php echo $a->id; ?>"style="border-radius:15px;" >ACTIVAR</button>
										<?php else : ?>
											<button class="btn btn-warning	 btn-sm suspender_alumno" data-view="alumnos" data-id="<?php echo $a->id; ?>"style="border-radius:15px;">SUSPENDER</button>
										<?php endif; ?>
										<a href="<?php echo buildURL('alumnos/borrar/' . $a->id); ?>" class="btn btn-sm btn-danger confirmar"style="border-radius:15px;">BORRAR</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<?php echo $d->alumnos->pagination; ?>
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