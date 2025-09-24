<?php
session_start();
include_once('../bd/conexion.php');
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$consulta = "SELECT id_docente, nombre_docente, ap_docente, am_docente, curp_docente, rfc_docente, tel_docente, perfil_docente,
            fecNac_docente, correo_docente, activo_docente FROM tbl_docentes";
$resultado = $conexion->prepare($consulta);
$resultado->execute();
$data = $resultado->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once "Layout/parte_superior.php" ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1,  shrink-to-fit=no">
    <link rel="shortcut icon" href="#" />
    <title>Horarios</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../plugins/bootstrap/css/bootstrap.min.css">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../css/main.css">
    <!--datables CSS básico-->
    <link rel="stylesheet" type="text/css" href="../plugins/datatables/datatables.min.css">
    <!--datables estilo bootstrap 4 CSS-->
    <link rel="stylesheet" type="text/css" href="../plugins/datatables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="../plugins/toastr/css/toastr.css">
</head>

<body>
    <header>
        <!--   <h3 class="text-center text-light"> Crud</h3>  -->
        <h4 class="text-center text-light">Docentes </h4>
    </header>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <button id="btnNuevoDoc" type="button" class="btn btn-success" data-toggle="moda">Nuevo Docente</button>
            </div>
        </div>
    </div>
    <br>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="table-responsive">
                    <table id="tablaDocentes" class="table table-striped table-bordered table-condensed" style="width: 100%">
                        <thead class="text-center">
                            <tr>
                                <th>Id</th>
                                <th>Nombre</th>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>CURP</th>
                                <th>RFC</th>
                                <th>Teléfono</th>
                                <th>Perfil</th>
                                <th>Fecha de Nacimiento</th>
                                <th>Correo</th>
                                <th>Activo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($data as $dat) {
                            ?>
                                <tr>
                                    <td><?php echo $dat['id_docente'] ?></td>
                                    <td><?php echo $dat['nombre_docente'] ?></td>
                                    <td><?php echo $dat['ap_docente'] ?></td>
                                    <td><?php echo $dat['am_docente'] ?></td>
                                    <td><?php echo $dat['curp_docente'] ?></td>
                                    <td><?php echo $dat['rfc_docente'] ?></td>
                                    <td><?php echo $dat['tel_docente'] ?></td>
                                    <td><?php echo $dat['perfil_docente'] ?></td>
                                    <td><?php echo $dat['fecNac_docente'] ?></td>
                                    <td><?php echo $dat['correo_docente'] ?></td>
                                    <td><?php echo $dat['activo_docente'] ?></td>
                                    <td></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para CRUD-->
    <div class="modal fade" id="modalDocCRUD" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="formDocentes">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre" class="col-form-label">Nombre:</label>
                            <input type="text" class="form-control" id="nom_docente">
                        </div>
                        <div class="form-group">
                            <label for="paterno" class="col-form-label">Apellido Paterno:</label>
                            <input type="text" class="form-control" id="ap_docente">
                        </div>
                        <div class="form-group">
                            <label for="materno" class="col-form-label">Apellido Materno:</label>
                            <input type="text" class="form-control" id="am_docente">
                        </div>
                        <div class="form-group">
                            <label for="curp" class="col-form-label">CURP:</label>
                            <input type="text" class="form-control" id="curp_docente">
                        </div>
                        <div class="form-group">
                            <label for="rfc" class="col-form-label">RFC:</label>
                            <input type="text" class="form-control" id="rfc_docente">
                        </div>
                        <div class="form-group">
                            <label for="telefono" class="col-form-label">Teléfono:</label>
                            <input type="text" class="form-control" id="telefono_docente">
                        </div>
                        <div class="form-group">
                            <label for="perfil" class="col-form-label">Perfil:</label>
                            <select id="perfil_docente" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="fecNac" class="col-form-label">Fecha de nacimiento:</label>
                            <input type="date" class="form-control" id="fecNac_docente">
                        </div>
                        <div class="form-group">
                            <label for="correo" class="col-form-label">Correo:</label>
                            <input type="text" class="form-control" id="correo_docente">
                        </div>
                        <div class="form-group">
                            <label for="activo" class="col-form-label">Activo:</label>
                            <select type="text" class="form-control" id="activo_docente">
                                <option value="0">Activo</option> 
                                <option value="1">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                        <button type="submit" id="btnGuardar" class="btn btn-dark">Guardar</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
    <div class="modal fade" id="modalDocCRUD_e" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="formDocentes_e">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre" class="col-form-label">Nombre:</label>
                            <input type="text" class="form-control" id="nom_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="paterno" class="col-form-label">Apellido Paterno:</label>
                            <input type="text" class="form-control" id="ap_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="materno" class="col-form-label">Apellido Materno:</label>
                            <input type="text" class="form-control" id="am_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="curp" class="col-form-label">CURP:</label>
                            <input type="text" class="form-control" id="curp_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="rfc" class="col-form-label">RFC:</label>
                            <input type="text" class="form-control" id="rfc_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="telefono" class="col-form-label">Teléfono:</label>
                            <input type="text" class="form-control" id="telefono_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="perfil" class="col-form-label">Perfil:</label>
                            <input type="text" class="form-control" id="perfil_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="fecNac" class="col-form-label">Fecha de nacimiento:</label>
                            <input type="text" class="form-control" id="fecNac_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="correo" class="col-form-label">Correo:</label>
                            <input type="text" class="form-control" id="correo_docente_e">
                        </div>
                        <div class="form-group">
                            <label for="activo" class="col-form-label">Activo:</label>
                            <input type="text" class="form-control" id="activo_docente_e">
                            <input type="hidden" id='id_docente'>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                        <button type="submit" id="btnGuardar" class="btn btn-dark">Guardar</button>
                    </div>
                </form>
            </div>

        </div>
    </div>


    <div class="modal fade" id="add-materia" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="formMateria">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre" class="col-form-label">Materia:</label>
                            <select id="materia_doc" style="width: 200px;" class="form-control" placeholder="" requiered>
                            </select>
                            <input type="hidden" id="id_docente_m">
                        </div>
                        <div class="form-group">
                            <label for="grupo" class="col-form-label">Grupo:</label>
                            <select id="grupo_doc" style="width: 200px;" class="form-control" placeholder="" requiered>
                            </select>
                        </div>
                    </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                            <button type="submit" id="btnGuardar" class="btn btn-dark">Guardar</button>
                        </div>
                </form>
            </div>

        </div>
    </div>

    <!-- jQuery, Poopers, js, Bootstrap JS-->
    <script src="../plugins/jquery/jquery-3.3.1.min.js"></script>
    <script src="popper/poper.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.min.js"></script>

    <!-- datatables JS-->
    <script type="text/javascript" src="../plugins/datatables/datatables.min.js"></script>
    <script type="text/javascript" src="../plugins/toastr/js/toastr.min.js"></script>
    <script type="text/javascript" src="../js/docente.js"></script>
</body>

</html>

<!--?php require_once "vistas/parte_inferior.php" ?-->