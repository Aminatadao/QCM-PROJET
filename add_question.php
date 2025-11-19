<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();
is_teacher(); // Vérifie que l'utilisateur est un enseignant

$id_qcm = $_GET['id_qcm'] ?? null;

if (!$id_qcm) {
    die("ID du QCM manquant");
}

// Vérifiez si l'enseignant a le droit d'accéder à ce QCM
$query = "SELECT * FROM qcm WHERE id_qcm = ? AND id_admin = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $id_qcm, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$qcm = mysqli_fetch_assoc($result);
if (!$qcm) {
    die("Vous n'avez pas le droit d'ajouter des questions à ce QCM.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question'];
    $choix_1 = $_POST['choix_1'];
    $choix_2 = $_POST['choix_2'];
    $choix_3 = $_POST['choix_3'];
    $correct = $_POST['correct'];

    $query = "INSERT INTO questions (question, choix_1, choix_2, choix_3, correct, id_qcm) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssii", $question, $choix_1, $choix_2, $choix_3, $correct, $id_qcm);

    if (mysqli_stmt_execute($stmt)) {
        $success = "Question ajoutée avec succès.";
    } else {
        $error = "Erreur lors de l'ajout de la question.";
    }
}
?>

<?php include 'includes/header.php'; ?>
<h1>Ajouter une Question au QCM : <?php echo htmlspecialchars($qcm['titre']); ?></h1>
<form method="POST">
    <label>Question</label>
    <input type="text" name="question" required>
    <label>Choix 1</label>
    <input type="text" name="choix_1" required>
    <label>Choix 2</label>
    <input type="text" name="choix_2" required>
    <label>Choix 3</label>
    <input type="text" name="choix_3" required>
    <label>Bonne réponse (1, 2 ou 3)</label>
    <input type="number" name="correct" min="1" max="3" required>
    <input type="hidden" name="id_qcm" value="<?php echo $id_qcm; ?>">
    <button type="submit">Ajouter</button>
</form>

<?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php include 'includes/footer.php'; ?>
