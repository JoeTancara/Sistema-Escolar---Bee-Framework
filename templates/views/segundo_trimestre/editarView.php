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
                    <form action="segundo_trimestre/post_modificar_notas" method="post">
                        <?php echo insert_inputs(); ?>
                        <div class="form-group">
    	                <label for="id_alumno">Id Alumno: <?php echo $d->a->id; ?></label>
                        <input type="hidden" class="form-control" name="id_alumno" id="id_alumno" value="<?php echo $d->a->id; ?>">
                        </div>   
                        <div class="form-group">
                            <label for="ser">Ser:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="ser" name="ser"  value="<?php echo $d->a->ver_nota->ser; ?>">
                        </div>
                        <div class="form-group">
                            <label for="saber">Saber:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="saber" name="saber" value="<?php echo $d->a->ver_nota->saber; ?>">
                        </div>
                        <div class="form-group">
                            <label for="hacer">Hacer:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="hacer" name="hacer" value="<?php echo $d->a->ver_nota->hacer; ?>">
                        </div>
                        <div class="form-group">
                            <label for="decidir">Decidir:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="decidir" name="decidir" value="<?php echo $d->a->ver_nota->decidir; ?>">
                        </div>
                        <div class="form-group">
                            <label for="autoevaluacion">Autoevaluación:</label>
                            <input  pattern="[0-9]+" type="text" class="form-control" id="autoevaluacion" name="autoevaluacion" value="<?php echo $d->a->ver_nota->autoevaluacion; ?>">
                        </div>
                        
                        <button class="btn btn-success" type="submit" >Actualizar Notas</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once INCLUDES . 'inc_footer.php'; ?>