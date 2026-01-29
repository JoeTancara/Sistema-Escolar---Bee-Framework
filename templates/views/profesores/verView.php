<?php require_once INCLUDES.'inc_header.php'; ?>
<div class="row">
	<div class="col-xl-6 col-md-6 col-12">
	<!-- Collapsable Card Example -->
	<div class="card shadow mb-4">
		<!-- Card Header - Accordion -->
		<a href="#profesor_data" class="d-block card-header py-3" data-toggle="collapse"
			role="button" aria-expanded="true" aria-controls="profesor_data">
			<h6 class="m-0 font-weight-bold text-primary"><?php echo sprintf('Profesor #%s', $d->p->numero); ?>
			<div class="float-right">
				<?php echo format_estado_usuario($d->p->status) ?>
			</div>
		</h6>
		</a>
		<!-- Card Content - Collapse -->
		<div class="collapse show" id="profesor_data">
			<div class="card-body">
				<form action="profesores/post_editar" method="post">
					<?php echo insert_inputs(); ?>
					<input type="hidden" name="id" value="<?php echo $d->p->id;?>" required>
					<div class="form-group">
						<label for="nombres">Nombres:</label>
						<input pattern="[a-zA-Z]{1-30}" type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $d->p->nombres;?>" required placeholder="Ingrese su nombre completo, solo se permiten letras.">
					</div>

					<div class="form-group">
						<label for="nombre">Apellidos:</label>
						<input pattern="[a-zA-Z]{1-30}" type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $d->p->apellidos;?>" required placeholder="Ingrese sus apellidos, solo se permiten letras.">
					</div>

					<div class="form-group">
						<label for="email">Correo Electronico:</label>
						<input type="email" class="form-control" id="email" name="email" value="<?php echo $d->p->email;?>" placeholder="Ingrese un correro electronico valido.">
					</div>

					<div class="form-group">
						<label  for="telefono">Telefono:</label>
						<input  pattern="[0-9]{1-11}" type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $d->p->telefono;?>" placeholder="Ingrese un numero de telefono valido">
					</div>
					<div class="form-group">
						<label for="ci">CI:</label>
						<input  type="text" pattern="{1-12}" class="form-control" id="ci" name="ci" value="<?php echo $d->p->ci;?>" placeholder="Ingrese su CI mas la extención.">
					</div>

					<div class="form-group">
						<label for="password">Contraseña:</label>
						<input type="password" class="form-control" id="password" name="password" placeholder="Conseña tiene que ser mayor a 8 caracteres.">
					</div>

					<div class="form-group">
						<label for="creado">Creado:</label>
						<input type="text" class="form-control" id="creado" name="creado" value="<?php echo format_date($d->p->creado);?>" disabled>
					</div>
					<button class="btn btn-success" type="submit">Guardar</button>
				</form>
			</div>
		</div>
	</div>
	</div>

	<div class="col-xl-6 col-md-6 col-12">
	<!-- Collapsable Card Example -->
	<div class="card shadow mb-4">
		<!-- Card Header - Accordion -->
		<a href="#profesor_materias" class="d-block card-header py-3" data-toggle="collapse"
			role="button" aria-expanded="true" aria-controls="profesor_materias">
			<h6 class="m-0 font-weight-bold text-primary">Listado de Materias</h6>
		</a>
		<!-- Card Content - Collapse -->
		<div class="collapse show" id="profesor_materias">
			<div class="card-body">
				<form id="profesor_asignar_materia_form" method="post">
					<?php echo insert_inputs(); ?>
					<input type="hidden" name="id" value="<?php echo $d->p->id;?>" required>
					<div class="form-group">
					

					<div class="form-group">
						<label for="materia">Materias Disponibles</label>
						<select name="materia" class="form-control" id="materia" required>
							<option value="">Una materia</option>
						</select>
					</div>
					<button class="btn btn-success" type="submit">Agregar</button>
				</form>
				<hr>
				<div class="wrapper_materias_profesor" data-id="<?php echo $d->p->id; ?>"></div>
			</div>
		</div>
	</div>
	</div>
</div>
<?php require_once INCLUDES.'inc_footer.php'; ?>