<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title;?></h6>
	</div>
		<div class="card-body">
		<?php if(!empty($d->materias->rows)):?>
		<div class="table-responsive">

		<table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
		<a href="<?php echo 'reportm'; ?>" class="btn btn-sml btn-success confirmar" style="border-radius:15px;">GENERAR PDF</a>
<hr>
				<thead class="bg-gradient-info text-white">
					<tr>
						<th width="5%">#</th>
						<th class="text-center">LISTA DE MATERIAS</th>
						<th class="text-center" width="30%">ACCIÓNES</th>
					</tr>
				</thead>
				
				<tbody>
					<?php foreach ($d->materias->rows as $m):?>
						<tr>
							<td><?php echo sprintf('<a href="materias/ver/%s">%s</a>', $m->id,$m->id); ?></td>
							<td class="text-center"><?php echo add_ellipsis($m->nombre,50); ?></td>
							<td class="text-center">
									<a href="<?php echo 'materias/ver/'.$m->id; ?>" class="btn btn-sm btn-success"  style="border-radius:15px;">VER</a>
									<a href="<?php echo buildURL('materias/borrar/'.$m->id); ?>" class="btn btn-sm btn-danger confirmar"  style="border-radius:15px;">BORRAR</a>
							</td>
						</tr>
					<?php endforeach;?>		
				</tbody>
			</table>
		<?php echo $d->materias->pagination; ?>
		</div>
		<?php else: ?>
			<div class="py-5 text-center">
			<img src="<?php echo IMAGES.'libro.png'; ?>" alt="no hay registros" style="width:250px">
			<p class="text-muted">No hay registros de materias en la base de datos.</p>
			</div>
			<?php endif;?>
	</div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>