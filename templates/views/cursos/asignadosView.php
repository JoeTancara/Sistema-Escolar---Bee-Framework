<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title;?></h6>
	</div>
	<div class="card-body">
		<?php if(!empty($d->cursos->rows)):?>
		<div class="table-responsive">
			<table class="table table-bordered text-center table-hover" id="dataTable" width="100%" cellspacing="0">
				<thead class="bg-gradient-info text-white">
					<tr>
						<th width="5%">#</th>
						<th>NOMBRE</th>
						<th>HORARIO</th>
						<th width="15%">ACCIÓN</th>
					</tr>
				</thead>
				
				<tbody>
					<?php foreach ($d->cursos->rows as $c):?>
						<tr>
							<td><?php echo sprintf('<a href="cursos/detalles/%s">%s</a>', $c->id,$c->numero); ?></td>
							<td><?php echo add_ellipsis($c->nombre,50); ?></td>
							<td>
								<?php if(is_file(UPLOADS.$c->horario)): ?>
									<a href="<?php echo get_uploaded_image($c->horario);?>" data-lightbox="<?php echo $c->numero; ?>" title="<?php echo sprintf('Horario del grupo %s', $c->nombre);?>">
									<span class="badge badge-pill badge-success"><i class="fas fa-image"></i>   Ver horario</span>
									</a>
								<?php else: ?>
									<small class="text-muted">No existe el horario</small>
								<?php endif; ?>
							</td>
							<td>
								<div class="btn-group">
									<a href="<?php echo 'cursos/detalles/'.$c->id; ?>" style="border-radius:10px;" class="btn btn-sm btn-success">VER CURSO</a>
								</div>
							</td>
						</tr>
					<?php endforeach;?>
				</tbody>
			</table>
		<?php echo $d->cursos->pagination; ?>
		</div>
		<?php else: ?>
			<div class="py-5 text-center">
			<img src="<?php echo IMAGES.'libro.png'; ?>" alt="no hay registros" style="width:250px">
			<p class="text-muted">No tienes cursos asignados.</p>
			</div>
			<?php endif;?>
	</div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>