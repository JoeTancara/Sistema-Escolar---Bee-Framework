<?php require_once INCLUDES . 'inc_header.php'; ?>
<!-- DataTales Example -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary"><?php echo $d->title; ?></h6>
	</div>
	<div class="card-body">
		<div class="row">
			<!-- PRIMER TRIMESTRE -->
			<div class="col-xl-4 col-md-6 mb-4">
				<div class="card shadow mb-4">
					<div class="card-header py-3 text-center">
						<h6 class="m-0 font-weight-bold text-primary">PRIMER TRIMESTRE</h6>
					</div>
					<div class="card-body ">
					<div class="col-auto  py-5 text-center">
					<img src="<?php echo get_image('pizarra.jpg')?>"  alt="" style="width:90%; border-radius:10px;" >
					<hr>
					<a href="<?php echo buildURL('notas/primer_trimestre'); ?>" class="btn btn-sm btn-info" style="border-radius:10px;">VER PRIMER TRIMESTRE</a>
					</div>
					</div>
				</div>
			</div>
			<!-- SEGUNDO TRIMESTRE -->
			<div class="col-xl-4 col-md-6 mb-4">
				<div class="card shadow mb-4">
					<div class="card-header py-3 text-center">
						<h6 class="m-0 font-weight-bold text-primary">SEGUNDO TRIMESTRE</h6>
					</div>
					<div class="card-body">
					<div class="col-auto  py-5 text-center">
					<img src="<?php echo get_image('pizarra.jpg')?>"  alt="" style="width:90%; border-radius:10px;" >
					<hr>
					<a href="<?php echo buildURL('notas/segundo_trimestre'); ?>" class="btn btn-sm btn-warning" style="border-radius:10px;">VER SEGUNDO TRIMESTRE</a>
					</div>
					</div>
				</div>
			</div>
			<!-- TERCER TRIMESTRE -->
			<div class="col-xl-4 col-md-6 mb-4">
				<div class="card shadow mb-4">
					<div class="card-header py-3 text-center">
						<h6 class="m-0 font-weight-bold text-primary">TERCER TRIMESTRE</h6>
					</div>
					<div class="card-body">
					<div class="col-auto  py-5 text-center">
						<img src="<?php echo get_image('pizarra.jpg')?>"  alt="" style="width:90%; border-radius:10px;" >
						<hr>
						<a href="<?php echo buildURL('notas/tercer_trimestre'); ?>" class="btn btn-sm btn-success" style="border-radius:10px;">VER TERCER TRIMESTRE</a>
						</div>	
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>