<?php require_once INCLUDES . 'inc_header.php'; ?>
<div class="row">
    <div class="col-xl-6 col-md-6 col-12">
        <!-- Collapsable Card Example -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#notas_data" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="notas_data">
                <h6 class="m-0 font-weight-bold text-primary"> <?php echo $d->title; ?></h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="notas_data">
                <div class="card-body">
                    <form action="segundo_trimestre/post_editar_notas" method="post">
                        <?php echo insert_inputs(); ?>
                        <div class="form-group">
    	                <label for="id_alumno">Id Alumno: <?php echo $d->a->id; ?></label>
                        <input type="hidden" class="form-control" name="id_alumno" id="id_alumno" value="<?php echo $d->a->id; ?>">
                        </div>   
                        <div class="form-group">
                            <label for="ser">Ser:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="ser" name="ser" placeholder="Ingrese entre 0 - 10">
                        </div>
                        <div class="form-group">
                            <label for="saber">Saber:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="saber" name="saber" placeholder="Ingrese entre 0 - 35">
                        </div>
                        <div class="form-group">
                            <label for="hacer">Hacer:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="hacer" name="hacer" placeholder="Ingrese entre 0 - 35">
                        </div>
                        <div class="form-group">
                            <label for="decidir">Decidir:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="decidir" name="decidir" placeholder="Ingrese entre 0 - 10">
                        </div>
                        <div class="form-group">
                            <label for="autoevaluacion">Autoevaluación:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="autoevaluacion" name="autoevaluacion" placeholder="Ingrese entre 0 - 10">
                        </div>
                        <button class="btn btn-success" type="submit" >Agregar Nota</button>
                    </formid_>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>