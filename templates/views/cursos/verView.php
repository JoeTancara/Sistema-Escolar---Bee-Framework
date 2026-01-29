<?php require_once INCLUDES . 'inc_header.php'; ?>
<div class="row">
	
	<!--INFORMACION DEL CURSO -->
	<div class="col-xl-4 col-md-6 col-12">
		<!-- Collapsable Card Example -->
		<div class="card shadow mb-4">
			<!-- Card Header - Accordion -->
			<a href="#curso_data" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_data">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo sprintf('Curso #%s', $d->c->numero); ?></h6>
			</a>
			<!-- Card Content - Collapse -->
			<div class="collapse show" id="curso_data">
				<div class="card-body">
					<form action="cursos/post_editar" method="post" enctype="multipart/form-data">
						<?php echo insert_inputs(); ?>
						<input type="hidden" name="id" value="<?php echo $d->c->id; ?>" required>
						<div class="form-group">
							<label for="nombre">Nombre:</label>
							<input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $d->c->nombre; ?>" required>
						</div>
						<div class="form-group">
							<label for="descripcion">Descripción:</label>
							<textarea name="descripcion" id="descripcion" cols="10" rows="5" class="form-control"><?php echo $d->c->descripcion; ?></textarea>
						</div>
						<div class="form-group">
							<label for="horario">Horario de Clases:</label>
							<input type="file" class="form-control" id="horario" name="horario" accept="image/png, image/gif, image/jpeg">
						</div>
						<button class="btn btn-success" type="submit">Guardar Cambios</button>
					</form>
				</div>
			</div>
		</div>

		<!-- Horario -->
		<div class="card shadow mb-4">
			<!-- Card Header - Accordion -->
			<a href="#curso_horario" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_horario">
				<h6 class="m-0 font-weight-bold text-primary">Horario de Clases</h6>
			</a>
			<!-- Card Content - Collapse -->
			<div class="collapse show" id="curso_horario">
				<div class="card-body">
					<?php if ($d->c->horario !== null) : ?>
						<?php if (is_file(UPLOADS . $d->c->horario)) : ?>
							<a href="<?php echo UPLOADED . $d->c->horario; ?>" data-lightbox="Horario" title="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>">
								<img src="<?php echo UPLOADED . $d->c->horario; ?>" alt="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>" class="img-fluid img-thumbnail">
							</a>
						<?php else : ?>
							<a href="<?php echo get_image('broken.png'); ?>" data-lightbox="Horario" title="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>">
								<img src="<?php echo get_image('broken.png'); ?>" alt="<?php echo sprintf('Horario del curso %s', $d->c->nombre); ?>" class="img-fluid img-thumbnail">
							</a>
							<p class="text-muted"><?php echo sprintf('El archivo <b>%s</b> no existe o esta dañado.') ?></p>
						<?php endif; ?>
					<?php else : ?>
						No hay un horario definido para este curso.
					<?php endif; ?>
				</div>
			</div>
		</div>

	</div>

	<!--ALUMNOS -->
	<div class="col-xl-4 col-md-6 col-12">
		
		<!-- Collapsable Card Example -->
		<div class="card shadow mb-4">
			
			<!-- Card Header - Accordion -->
			<a href="#curso_alumnos" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_alumnos">	
			<h6 class="m-0 font-weight-bold text-primary">Alumnos Inscritos</h6>
			</a>
			<!-- Card Content - Collapse -->
			<div class="collapse show" id="curso_alumnos">
				<div class="card-body">
					<div class="wrapper_alumnos_curso" data-id="<?php echo $d->c->id; ?>">

					</div>
				</div>
			</div>
		</div>
	</div>
	
	<!--MATERIAS Y PROFESORES -->
	<div class="col-xl-4 col-md-6 col-12">
		<!-- Collapsable Card Example -->
		<div class="card shadow mb-4">
			<!-- Card Header - Accordion -->
			<a href="#curso_materias" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="curso_materias">
				<h6 class="m-0 font-weight-bold text-primary">Materias y Profesores</h6>
			</a>
			<!-- Card Content - Collapse -->
			<div class="collapse show" id="curso_materias">
				<div class="card-body">
					<form id="curso_asignar_materia_form" method="post">
						<?php echo insert_inputs(); ?>
						<input type="hidden" name="id_curso" value="<?php echo $d->c->id; ?>" required>
						<div class="form-group">


							<div class="form-group">
								<label for="id_mp">Seleccione una opcion disponible</label>
								<select name="id_mp" id="id_mp" class="form-control" required>
									<option value=""></option>
								</select>
							</div>
							<button class="btn btn-success" type="submit">Agregar</button>
					</form>
					<hr>
					<div class="wrapper_materias_curso" data-id="<?php echo $d->c->id; ?>"></div>
				</div>
			</div>
		</div>
	</div>

</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>