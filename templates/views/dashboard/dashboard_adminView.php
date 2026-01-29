<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- Content Row -->
<div class="row">

	<!-- Carta de Materias -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-primary shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Materias:</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $d->stats->materias;?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-book fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Carta de Cursos -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-success shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Cursos:</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $d->stats->cursos;?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-user-friends fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Earnings (Monthly) Card Example -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-info shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-info text-uppercase mb-1">Alumnos:</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $d->stats->alumnos;?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-users fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>


	<!-- Pending Requests Card Example -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-warning shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Profesores:</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $d->stats->profesores;?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-layer-group fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- GRAFICAS -->

<div class="row">
	<!-- GRAFICA DE LECCIONES DEL AÑO -->
	<div class="col-xl-6">
		<div class="card shadow mb-4">
		<!-- Card Header - Dropdown -->
		<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
			<h6 class="m-0 font-weight-bold text-primary">Resumen de Lecciones:</h6>
			<div class="dropdown no-arrow">
				<a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
				</a>
				<div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
					<div class="dropdown-header">Acciones:</div>
					<a class="dropdown-item recargar_resumen_enseñanza_chart" href="#"><i class="fas fa-sync fa-fw"> Recargar</i></a>
				</div>
			</div>
		</div>
		<!-- Card Body -->
		<div class="card-body">
			<div class="chart-area">
				<canvas id="resumen_enseñanza_chart"></canvas>
			</div>
		</div>
		</div>
	</div>

	<!-- GRAFICA DE NOTAS DEL AÑO -->
	<!-- <div class="col-xl-6">
		<div class="card shadow mb-4">
			
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary text-center">Resumen de Notas:</h6>
				<div class="dropdown no-arrow">
					<a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
					</a>
					<div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
						<div class="dropdown-header">Acciones:</div>
						<a class="dropdown-item recargar_resumen_notas_chart" href="#"><i class="fas fa-sync fa-fw"> Recargar</i></a>
					</div>
				</div>
			</div>
			
			<div class="card-body">
				<div class="chart-area">
					<canvas id="resumen_notas_chart"></canvas>
				</div>
			</div>
		</div>
	</div> -->

	
	<!-- GRAFICA DE ESCALAS -->
	<!-- <div class="col-xl-8 col-lg-7">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary text-center">Resumen de Ingresos:</h6>
				<div class="dropdown no-arrow">
					<a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
					</a>
					<div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
						<div class="dropdown-header">Acciones:</div>
						<a class="dropdown-item recargar_resumen_ingresos_chart" href="#"><i class="fas fa-sync fa-fw"> Recargar</i></a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="chart-area">
					<canvas id="resumen_ingresos_chart"></canvas>
				</div>
			</div>
		</div>
	</div> -->

	<!-- GRAFICA PASTEL -->
	<div class="col-xl-6 col-lg-6">
		<div class="card shadow mb-4">
			<!-- Card Header - Dropdown -->
			<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
				<h6 class="m-0 font-weight-bold text-primary text-center">Usuarios:</h6>
				<div class="dropdown no-arrow">
					<a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
					</a>
					<div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
						<div class="dropdown-header">Acciones:</div>
						<a class="dropdown-item recargar_resumen_comunidad_chart" href="#"><i class="fas fa-sync fa-fw"> Recargar</i></a>
					</div>
				</div>
			</div>
			<!-- Card Body -->
			<div class="card-body">
				<div class="chart-pie pt-4 pb-2">
					<canvas id="resumen_comunidad_chart"></canvas>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- UBICACION y PORCENTAJE -->
<div class="row">
	<!-- Content Column -->
	<div class="col-lg-6 mb-4">

		<!-- PORCENTAJE -->
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<h6 class="m-0 font-weight-bold text-primary text-center">Porcentajes:</h6>
			</div>
			<div class="card-body">
				<?php foreach(get_proyecto() as $p):?>
					<h4 class="small font-weight-bold"><?php echo $p['titulo']?>
						<?php if($p['progreso'] === 100):?>
							<span class="float-right">¡Satisfactorio!</span>
						<?php else:?>
							<span class="float-right"><?php echo sprintf('%s%%', $p['progreso']);?></span>
						<?php endif;?>
					</h4>
					<div class="progress mb-4">
						<div class="progress-bar <?php echo sprintf('bg-%s', $p['tipo']);?>"
						role="progressbar" 
						style="<?php echo sprintf('width: %s%%', $p['progreso']);?>" 
						aria-valuenow="<?php echo $p['progreso'];?>" ç
						aria-valuemin="0" 
						aria-valuemax="100"></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>


	</div>
	<div class="col-lg-6 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 text-center">
				<h6 class="m-0 font-weight-bold text-primary">Ubicación Geografica:</h6>
			</div>
			<div class="card-body">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3824.455568906564!2d-68.19142408582063!3d-16.55356094649223!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915edf2872e87e73%3A0x6578eeb523a717ba!2sUnidad%20Educativa%20Dr.%20Aniceto%20Arce%20A!5e0!3m2!1ses!2sbo!4v1667616427924!5m2!1ses!2sbo" 
				width="450" height="300" style="border:0;" allowfullscreen="" loading="lazy" 
				referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
		</div>	
	</div>
</div>
<!-- MISION Y VISION -->
<div class="row">
	<!-- MISION -->
	<div class="col-xl-6 col-md-6 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 text-center">
				<h6 class="m-0 font-weight-bold text-primary">Misión:</h6>
			</div>
			<div class="card-body">
				<p class="text-justify">Formar alumnos críticos, reflexivos para un medio competitivo de exigencia y calidad, en un ambiente de respeto centrado en las necesidades, capacidades de cada educando. Integrando al conocimiento de la formación cultural, espiritual y emocional para que lleguen a ser capaces de desenvolverse de manera más eficaz y eficiente en su medio social, donde sepan trabajar en equipo, irradiando un espíritu positivo. Fuente de Información</p>
			</div>
		</div>
	</div>

	<!-- VISION -->
	<div class="col-xl-6 col-md-6 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 text-center">
				<h6 class="m-0 font-weight-bold text-primary">Visión:</h6>
			</div>
			<div class="card-body">
				<p class="text-justify">La Unidad educativa “Dr. Aniceto Arce” en la gestión, será líder en brindar una educación de calidad, contando con un personal docente 100% normalista calificado, que facilite procesos participativos de desarrollo integral de los alumnos responsables, proactivos, críticos, íntegros y creativos para satisfacer sus necesidades básicas de aprendizaje. Una vez insertados a la sociedad, contribuyan al desarrollo de sí mismos, de su familia y de su comunidad en marco al Proyecto de la Unidad Educativa. Fuente de Información:</p>
			</div>
		</div>	
	</div>
</div>




<?php require_once INCLUDES . 'inc_footer.php'; ?>