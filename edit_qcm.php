<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

$id_qcm = $_GET['id_qcm'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $query = "UPDATE qcm SET titre = ? WHERE id_qcm = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $titre, $id_qcm);
    if (mysqli_stmt_execute($stmt)) {
        $success = "QCM modifié avec succès.";
        header("Location: view_qcm.php");
        exit();
    } else {
        $error = "Erreur lors de la modification du QCM.";
    }
}

$query = "SELECT * FROM qcm WHERE id_qcm = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_qcm);
mysqli_stmt_execute($stmt);
$qcm = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<?php include 'includes/header.php'; ?>
<h1>Modifier le QCM</h1>
<form method="POST">
    <label>Titre du QCM</label>
    <input type="text" name="titre" value="<?php echo $qcm['titre']; ?>" required>
    <button type="submit">Modifier</button>
</form>
<?php if (isset($success)) echo "<p>$success</p>"; ?>
<?php if (isset($error)) echo "<p>$error</p>"; ?>
<?php include 'includes/footer.php'; ?>
