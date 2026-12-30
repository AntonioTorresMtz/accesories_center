<?php
include("db.php");
$conn = conectar();
include("includes/header.php");
if (isset($_SESSION['mensaje_Faltante'])) {

    $mensaje = $_SESSION['mensaje_Faltante'];

    if ($mensaje === 'proveedor') {
        echo "<script>
            Swal.fire(
                '¡Encargo registrado!',
                'Se guardó correctamente el proveedor.',
                'success'
            );
        </script>";
    }

    if ($mensaje === 'completado') {
        echo "<script>
            Swal.fire(
                '¡Faltante completado!',
                'El registro se actualizó correctamente.',
                'success'
            );
        </script>";
    }

    unset($_SESSION['mensaje_Faltante']);
}
?>

<div class="container">
    <h1>Teléfonos</h1>
    <div class="row">
        <div></div>
        <form action="registros/faltante.php" method="POST" id="formulario"
            class="col-md-3 shadow p-3 align-self-start">
            <div class="row text-center">
                <h4>Notas para faltantes</h4>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="descripcion">Anotacion:</label>
                        <textarea name="descripcion" class="form-control" id="descripcion" cols="30" rows="10"
                            placeholder="Tipo - Modelo - Marca"></textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center mt-3">
                    <button class="btn btn-dark">Guardar</button>
                </div>
            </div>
        </form>
        <div class="col-md-9 ml-5">
            <div class="table-responsive" style="max-height: 600px;">
                <table class="table table-striped table-borderless table-hover">
                    <thead>
                        <tr>
                            <th>Anotacion</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="result">
                        <?php
                        $query = "SELECT id_faltante, descripcion, fecha, proveedor
                                FROM faltantes
                                WHERE completado = 0
                                ORDER BY fecha DESC";

                        $res = $conn->query($query);

                        while ($row = $res->fetch_array(MYSQLI_ASSOC)) {

                            $id = (int)$row['id_faltante'];

                            echo "<tr>
                <td>" . htmlspecialchars($row['descripcion']) . "</td>
                <td>" . htmlspecialchars($row['fecha']) . "</td>
                <td class='text-nowrap'>";

                            if (empty($row['proveedor'])) {
                                echo "
                <button type='button'
                    class='btn btn-warning btn-sm btn-encargado'
                    data-id='$id'
                    data-bs-toggle='modal'
                    data-bs-target='#modalEncargado'>
                    <i class='fas fa-shopping-cart'></i> Encargado
                </button>";
                            } else {
                                echo "
                <button type='button'
                    class='btn btn-secondary btn-sm'
                    disabled>
                    Encargado: " . htmlspecialchars($row['proveedor']) . "
                </button>";
                            }

                            echo "
                <button type='button'
                    class='btn btn-success btn-sm btn-completado'
                    data-id='$id'>
                    <i class='fas fa-check'></i> Completado
                </button>

              </td>
            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal encargado -->
<div class="modal fade" id="modalEncargado" tabindex="-1"
    role="dialog" aria-labelledby="tituloModal" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="registros/actualizarFaltante.php" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModal">
                        Registrar encargo
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Cerrar">
                    </button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="id_faltante"
                        id="id_encargado">

                    <input type="hidden" name="accion"
                        value="encargar">

                    <div class="form-group">
                        <label for="encargado">
                            ¿Con quién se hizo el encargo?
                        </label>

                        <input type="text"
                            name="proveedor"
                            id="encargado"
                            class="form-control"
                            placeholder="Nombre del proveedor o persona"
                            maxlength="150"
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-warning">
                        Guardar encargo
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Formulario oculto para completar -->
<form action="registros/actualizarFaltante.php"
    method="POST" id="formCompletado">

    <input type="hidden" name="id_faltante" id="id_completado">
    <input type="hidden" name="accion" value="completar">

</form>
<?php
include("includes/footer.php")
?>