<?php
session_start();

include("../db.php");
$conn = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_var(
        $_POST['id_faltante'] ?? null,
        FILTER_VALIDATE_INT
    );

    $accion = $_POST['accion'] ?? '';

    if ($id && $id > 0) {

        if ($accion === 'encargar') {

            $encargado = trim($_POST['proveedor'] ?? '');

            if ($encargado !== '') {

                $query = "UPDATE faltantes
                          SET proveedor = ?
                          WHERE id_faltante = ?
                          AND completado = 0
                          AND (proveedor IS NULL OR proveedor = '')";

                $stmt = $conn->prepare($query);
                $stmt->bind_param("si", $encargado, $id);

                if ($stmt->execute() && $stmt->affected_rows > 0) {
                    $_SESSION['mensaje_Faltante'] = 'proveedor';
                }

                $stmt->close();
            }

        } elseif ($accion === 'completar') {

            $query = "UPDATE faltantes
                      SET completado = 1
                      WHERE id_faltante = ?
                      AND completado = 0";

            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $id);

            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $_SESSION['mensaje_Faltante'] = 'completado';
            }

            $stmt->close();
        }
    }
}

$conn->close();

header("Location: ../faltantes.php");
exit();