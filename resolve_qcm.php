<?php
$id_qcm = $_GET['id_qcm']; // L'ID du QCM passé dans l'URL

$query = "SELECT * FROM questions WHERE id_qcm = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_qcm); // Assurez-vous que vous utilisez l'ID du QCM
mysqli_stmt_execute($stmt);
$result_questions = mysqli_stmt_get_result($stmt);
?>

<!-- Affichage des questions -->
<form method="POST" action="submit_qcm.php">
    <?php while ($question = mysqli_fetch_assoc($result_questions)): ?>
        <div>
            <p><?php echo $question['question']; ?></p>
            <label>
                <input type="radio" name="question_<?php echo $question['id_question']; ?>" value="1">
                <?php echo $question['choix_1']; ?>
            </label>
            <label>
                <input type="radio" name="question_<?php echo $question['id_question']; ?>" value="2">
                <?php echo $question['choix_2']; ?>
            </label>
            <label>
                <input type="radio" name="question_<?php echo $question['id_question']; ?>" value="3">
                <?php echo $question['choix_3']; ?>
            </label>
        </div>
    <?php endwhile; ?>
    <button type="submit">Soumettre le QCM</button>
</form>








<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

// Assurez-vous que l'ID du QCM est passé correctement dans l'URL
$id_qcm = $_GET['id_qcm']; // L'ID du QCM passé via l'URL

// Préparer la requête SQL pour récupérer les questions du QCM spécifié
$query = "SELECT * FROM questions WHERE id_qcm = ?"; // La requête avec un paramètre pour filtrer par id_qcm
$stmt = mysqli_prepare($conn, $query); // Préparer la requête

// Lier le paramètre à la requête préparée
mysqli_stmt_bind_param($stmt, "i", $id_qcm); // Le "i" signifie que l'ID du QCM est un entier

// Exécuter la requête préparée
mysqli_stmt_execute($stmt);

// Récupérer les résultats
$result = mysqli_stmt_get_result($stmt);

// Vérifier s'il y a des questions récupérées pour le QCM
if (mysqli_num_rows($result) > 0) {
    // Affichage des questions
    while ($question = mysqli_fetch_assoc($result)) {
        echo "<p>Question: " . $question['question'] . "</p>";
        echo "<p>Choix 1: " . $question['choix_1'] . "</p>";
        echo "<p>Choix 2: " . $question['choix_2'] . "</p>";
        echo "<p>Choix 3: " . $question['choix_3'] . "</p>";
    }
} else {
    echo "<p>Aucune question trouvée pour ce QCM.</p>";
}

// Fermer la déclaration préparée
mysqli_stmt_close($stmt);
?>
