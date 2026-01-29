<?php require_once INCLUDES . 'inc_header.php';
//require './../../../app/classes/Db.php';
$curso = $_GET['curso'];
$conect = new Db();
$query= $conect->connect()->prepare('select nombre_completo
from usuarios u
inner join cursos_alumnos ca
on u.id = ca.id_alumno
where id_curso = '.$curso.'');
$query->execute();
$datos=$query->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow mb-4">

    <div class="card-body">
        <?php if (empty($d->an->alumnos_notas->rows)) : ?>
            <div class="table-responsive">
                <table class="table table-bordered text-center table-hover " id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gradient-info text-white ">
                        <tr>
                            <th width="45%">NOMBRES</th>
                            <th>SER</th>
                            <th>SABER</th>
                            <th>HACER</th>
                            <th>DECIDIR</th>
                            <th>AUTOEVALUACIÓN</th>
                            <th>PROMEDIO</th>
                            <th>ACCIÓN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos as $value ) : ?>
                            <tr>
                                <td><b><?php echo $value['nombre_completo']; ?></b></td>
                                <!-- <td><?php echo $value['ser']; ?></td>
                                <td><?php echo $value['saber']; ?></td>
                                <td><?php echo $value['hacer']; ?></td>
                                <td><?php echo $value['decidir']; ?></td>
                                <td><?php echo $value['autoevaluacion']; ?></td>-->
                                <td></td>
                                <td>
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModalLong">
                                    EDITAR
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLongTitle">Primer Trimestre</h5>
                                                    <button <?php echo buildURL('notas/agregar'); ?> type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="notas/agregar" method="post">
                                                        <?php echo insert_inputs(); ?>
                                                        <div class="">
                                                            <label for="ser">SER:</label>
                                                            <input type="number" pattern="[0-9]+" class="form-control" id="ser" name="ser" placeholder="Ingresar ser de 0 - 10" required>
                                                        </div>
                                                        <div class="">
                                                            <label for="saber">SABER:</label>
                                                            <input type="text" pattern="[0-9]+" class="form-control" id="saber" name="saber" placeholder="Ingresar saber de 0 - 35" required>
                                                        </div>
                                                        <div class="">
                                                            <label for="hacer">HACER</label>
                                                            <input type="text" pattern="[0-9]+" class="form-control" id="hacer" name="hacer" placeholder="Ingresar hacer de 0 - 35" required>
                                                        </div>
                                                        <div class="">
                                                            <label for="decidir">DECIDIR</label>
                                                            <input type="text" pattern="[0-9]+" class="form-control" id="decidir" name="decidir" placeholder="Ingresar decidir de 0 - 10" required>
                                                        </div>
                                                        <br>
                                                        <div class="">
                                                            <label for="autoevaluacion">AUTOEVALUACIÓN</label>
                                                            <input type="text" pattern="[0-9]+" class="form-control" id="autoevaluacion" name="autoevaluacion" placeholder="Ingresar autoevaluación de 0 - 10" required>
                                                        </div>
                                                        <br>
                                                        <div class="">
                                                            <label for="promedio">PROMEDIO FINAL</label>
                                                            <input class="form-control" pattern="[0-9]+" id="promedio" name="promedio" placeholder="Promedio final de 0 - 100" required>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">CERRAR</button>
                                                    <button type="submit" class="btn btn-primary" <?php echo empty($d->cursos)? 'disable' : null; ?>>GUARDAR</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        <?php else : ?>
            <div class="py-5 text-center">
                <img src="<?php echo IMAGES . 'libro.png'; ?>" alt="no hay registros" style="width:250px">
                <p class="text-muted">No tienes cursos asignados.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once INCLUDES . 'inc_footer.php'; ?>