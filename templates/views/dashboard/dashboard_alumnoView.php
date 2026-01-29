<?php require_once INCLUDES . 'inc_header.php'; ?>

<!-- Content Row -->
<div class="row">

	<!-- Earnings (Monthly) Card Example -->
	<div class="col-xl-4 col-md-6 mb-4">
		<div class="card border-left-primary shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">CURSO</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo empty($d->curso) ? 'Sin curso asignado': sprintf('<a href="alumno/curso">%s</a>', $d->curso->nombre); ?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-user-friends fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Earnings (Monthly) Card Example -->
	<div class="col-xl-4 col-md-6 mb-4">
		<div class="card border-left-success shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-success text-uppercase mb-1">MATERIAS</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><a href="alumno/curso">Ver Materias</a></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-book fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>
    	<!-- Earnings (Monthly) Card Example -->
	<div class="col-xl-4 col-md-6 mb-4">
		<div class="card border-left-info shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-info text-uppercase mb-1">LECCIONES</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><a href="alumno/lecciones">Ver Lecciones</a></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-layer-group fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Pending Requests Card Example -->
	<!-- <div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-warning shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">NOTAS</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><a href="alumno/notas">Ver Notas</a></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-pencil-alt fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div> -->
</div>
<div class="row">
<!-- MISION Y VISION -->
<div class="col">
	<!-- MISION -->
	<div class="col-xl-12 col-md-12 mb-6">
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
	<div class="col-xl-12 col-md-12 mb-6">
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
<div class="col-lg-6 mb-4">
		<div class="card shadow mb-4">
			<div class="card-header py-3 text-center">
				<h6 class="m-0 font-weight-bold text-primary">Ubicación Geografica:</h6>
			</div>
			<div class="card-body">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3824.455568906564!2d-68.19142408582063!3d-16.55356094649223!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915edf2872e87e73%3A0x6578eeb523a717ba!2sUnidad%20Educativa%20Dr.%20Aniceto%20Arce%20A!5e0!3m2!1ses!2sbo!4v1667616427924!5m2!1ses!2sbo" 
				width="450" height="500" style="border:0;" allowfullscreen="" loading="lazy" 
				referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
		</div>	
	</div>
	</div>


<?php require_once INCLUDES . 'inc_footer.php'; ?>