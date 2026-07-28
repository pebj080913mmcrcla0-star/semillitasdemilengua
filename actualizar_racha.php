<?php
session_start();

$conn = new mysqli("localhost", "root", "", "aprende_otomi");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if (!isset($_SESSION['id_racha'])) {
    die("No se encontró id_racha en la sesión");
}

$idracha = $_SESSION['id_racha'];

$sqlUpdate = "UPDATE racha
              SET dias_consecutivos = dias_consecutivos + 1,
                  fecha_fin = CURDATE()
              WHERE id_racha = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("i", $idracha);

if ($stmtUpdate->execute()) {
    $sqlSelect = "SELECT dias_consecutivos, fecha_fin FROM racha WHERE id_racha = ?";
    $stmtSelect = $conn->prepare($sqlSelect);
    $stmtSelect->bind_param("i", $idracha);
    $stmtSelect->execute();
    $resultSelect = $stmtSelect->get_result();
    $racha = $resultSelect->fetch_assoc();

    echo json_encode([
        "mensaje" => "Racha actualizada correctamente",
        "dias_consecutivos" => $racha['dias_consecutivos'],
        "fecha_fin" => $racha['fecha_fin']
    ]);

    $stmtSelect->close();
} else {
    echo json_encode(["mensaje" => "Error al actualizar la racha: " . $conn->error]);
}

$stmtUpdate->close();
$conn->close();
?>
