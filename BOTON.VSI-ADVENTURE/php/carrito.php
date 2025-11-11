<?php
include_once('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre_cliente'];
    $destino = $_POST['destino'];
    $personas = $_POST['personas'];
    $inicio = $_POST['fecha_inicio'];
    $fin = $_POST['fecha_fin'];
    $pago = $_POST['metodo_pago'];
    $total = $_POST['total'];

    $stmt = $conn->prepare("INSERT INTO paquetes (nombre_cliente, destino, personas, fecha_inicio, fecha_fin, metodo_pago, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisssd", $nombre, $destino, $personas, $inicio, $fin, $pago, $total);

    if ($stmt->execute()) {
        echo "<h2>✅ Paquete guardado exitosamente</h2>";
        echo "<a href='../index.html'>Volver al inicio</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
