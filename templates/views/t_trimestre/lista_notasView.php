<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title; ?></h6>
	</div>
	<div class="card-body">
		<?php if (!empty($d->nt->ver_nota->rows)) : ?>
			<div class="table-responsive">
			<a href="<?php echo 'reportt'; ?>" class="btn btn-sml btn-success confirmar" style="border-radius:15px;">GENERAR PDF</a>
			<hr>
				<table class="table table-bordered table-hover " id="dataTable" width="100%" cellspacing="0">
					<thead class="table-dark bg-gradient-info text-white">
						<tr>
							<th class="text-center">NOMBRES</th>
							<th class="text-center">SER</th>
							<th class="text-center">SABER</th>
							<th class="text-center">HACER</th>
                            <th class="text-center">DECIDIR</th>
							<th class="text-center">AUTOEVALUACION</th>
						</tr>
					</thead>

					<tbody>
						<?php foreach ($d->nt->ver_nota->rows as $nt) : ?>
							<tr>
								<td><?php echo empty($nt->nombre_completo) ? '0' : add_ellipsis($nt->nombre_completo, 50); ?></td>
								<td><?php echo empty($nt->ser) ? '0' : $nt->ser; ?></td>
								<td><?php echo empty($nt->saber) ? '0' : $nt->saber; ?></td>
                                <td><?php echo empty($nt->hacer) ? '0' : $nt->hacer; ?></td>
								<td><?php echo empty($nt->decidir) ? '0' : $nt->decidir; ?></td>
								<td><?php echo empty($nt->autoevaluacion) ? '0' : $nt->autoevaluacion; ?></td>
                                <td></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

			</div>
		<?php else : ?>
			<div class="py-5 text-center">
				<img src="<?php echo IMAGES . 'libro.png'; ?>" alt="no hay registros" style="width:250px">
				<p class="text-muted">No registraste ninguna nota de ningun alumno.</p>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>