<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM notas WHERE id = $id");

header("Location: comentarios.php");
exit;
?>
