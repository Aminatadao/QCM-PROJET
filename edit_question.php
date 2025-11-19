<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

$id_question = $_GET['id_question'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question'];
    $choix_1 = $_POST['choix_1'];
    $choix_2 = $_POST['choix_2'];
    $choix_3 = $_POST['choix_3'];
    $correct = $_POST['correct'];

    $query = "UPDATE questions SET question = ?, choix_1 = ?, choix_2 = ?, choix_3 = ?, correct = ? WHERE id_question = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssii", $question, $choix_1, $choix_2, $choix_3, $correct, $id_question);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: question.php?id_qcm=" . $_POST['id_qcm']);
        exit();
    } else {
        $error = "Erreur lors de la modification de la question.";
    }
}

$query = "SELECT * FROM questions WHERE id_question = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_question);
mysqli_stmt_execute($stmt);
$question = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<?php include 'includes/header.php'; ?>
<h1>Modifier la Question</h1>
<form method="POST">
    <label>Question</label>
    <input type="text" name="question" value="<?php echo $question['question']; ?>" required>
    <input type="hidden" name="id_qcm" value="<?php echo $question['id_qcm']; ?>">
    <button type="submit">Modifier</button>
</form>
<?php if (isset($error)) echo "<p>$error</p>"; ?>
<?php include 'includes/footer.php'; ?>
