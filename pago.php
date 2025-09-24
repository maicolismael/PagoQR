<?php
$mysqli = new mysqli("host_railway", "usuario", "password", "nombre_bd");

$token = $_GET['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['identificador'];
    $monto = $_POST['monto'];

    $stmt = $mysqli->prepare("UPDATE pagos SET identificador=?, monto=?, estado='PAGADO' WHERE token=?");
    $stmt->bind_param("sds", $id, $monto, $token);
    $stmt->execute();

    echo "<h2>✅ Pago registrado correctamente</h2>";
    exit;
}
?>

<form method="POST">
    <label>Identificador:</label><br>
    <input type="text" name="identificador" required><br><br>

    <label>Monto:</label><br>
    <input type="number" step="0.01" name="monto" required><br><br>

    <button type="submit">Confirmar Pago</button>
</form>
