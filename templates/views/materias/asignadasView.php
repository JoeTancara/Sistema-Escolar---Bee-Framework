<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title;?></h6>
	</div>
		<div class="card-body">
		<?php if(!empty($d->materias)):?>
		<div class="table-responsive">

		<table class="table table-bordered text-center table-hover" id="dataTable" width="100%" cellspacing="0">
				<thead class="bg-gradient-info text-white">
					<tr>
						<th>NOMBRE</th>
						<th width="45%">ACCIÓN</th>
					</tr>
				</thead>
				
				<tbody>
					<?php foreach ($d->materias as $m):?>
						<tr>
							<td><a href="<?php echo sprintf('cursos/materia/%s', $m->id); ?>" ><?php echo $m->nombre; ?></a></td>
							<td>
                                <a class="btn btn-success btn-sm" style="border-radius:10px;"  href="<?php echo sprintf('cursos/materia/%s', $m->id); ?>" >VER LECCCIÓN</a>
                                <a class="btn btn-info btn-sm" style="border-radius:10px;" href="<?php echo buildURL('lecciones/agregar',['id_materia'=> $m->id], false, false); ?>"> AGREGAR LECCIÓN</a>
							</td>
						</tr>
					<?php endforeach;?>		
				</tbody>
			</table>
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