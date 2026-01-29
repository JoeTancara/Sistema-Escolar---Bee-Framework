<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title;?></h6>
	</div>
	<div class="card-body">
		<?php if(!empty($d->cursos->rows)):?>
		<div class="table-responsive">
			<table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
				<thead class="table-dark  bg-gradient-info text-white">
					<tr>
						<th width="5%">#</th>
						<th class="text-center">LISTA DE LOS CURSOS</th>
						<th class="text-center" >HORARIO</th>
						<th  class="text-center" width="15%">ACCIÓNES</th>
					</tr>
				</thead>
				
				<tbody>
					<?php foreach ($d->cursos->rows as $c):?>
						<tr>
							<td><?php echo sprintf('<a href="cursos/ver/%s">%s</a>', $c->id,$c->numero); ?></td>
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
									<a href="<?php echo 'cursos/ver/'.$c->id; ?>" class="btn btn-sm btn-success" style="border-radius:15px;">VER</a>
									<a href="<?php echo buildURL('cursos/borrar/'.$c->id); ?>" class="btn btn-sm btn-danger confirmar" style="border-radius:15px;">BORRAR</a>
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
			<p class="text-muted">No hay registros en la base de datos.</p>
			</div>
			<?php endif;?>
	</div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>