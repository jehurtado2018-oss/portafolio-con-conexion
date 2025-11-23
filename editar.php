<?php
include 'db.php';

$id = $_GET['id'];

if (isset($_POST['actualizar'])) {
    $nuevaNota = $_POST['nota'];
    $conn->query("UPDATE notas SET nota='$nuevaNota' WHERE id=$id");
    header("Location: comentarios.php");
    exit;
}

$resultado = $conn->query("SELECT * FROM notas WHERE id=$id");
$nota = $resultado->fetch_assoc();
?>

<h3>Edita tu nota</h3>
<form method="post">
    <textarea name="nota"><?= $nota['nota'] ?></textarea><br>
    <button type="submit" name="actualizar">Guardar cambios</button>
</form>
