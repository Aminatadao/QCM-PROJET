<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

$id_qcm = $_GET['id_qcm'];

$query = "DELETE FROM questions WHERE id_qcm = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_qcm);
mysqli_stmt_execute($stmt);

$query = "DELETE FROM qcm WHERE id_qcm = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_qcm);
mysqli_stmt_execute($stmt);

header("Location: view_qcm.php");
exit();
?>
