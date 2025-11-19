<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated(); // authentifie l'etudiant

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_qcm = $_POST['id_qcm'];
    $total_questions = 0;
    $correct_answers = 0;

    foreach ($_POST as $key => $value) {
        if (strpos($key, 'choix') === 0) {
            $id_question = str_replace('choix', '', $key);
            $choix = $value;

            // Insérer la réponse de l'étudiant dans la table reponse_etudiant
            $query = "INSERT INTO reponses_etudiant (choix, id_etudiant, id_question) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "iii", $choix, $user_id, $id_question);
            mysqli_stmt_execute($stmt);

            // Vérifier si la réponse est correcte
            $query = "SELECT correct FROM questions WHERE id_question = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $id_question);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            if ($row['correct'] == $choix) {
                $correct_answers++;
            }

            $total_questions++;
        }
    }

    // Calcul du score en pourcentage
    $score = ($total_questions > 0) ? round(($correct_answers / $total_questions) * 100) : 0;

    // Insérer le score dans la table soumission_qcm
    $query = "INSERT INTO soumission_qcm (date_soumission, score, id_etudiant, id_qcm) VALUES (NOW(), ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iii", $score, $user_id, $id_qcm);
    mysqli_stmt_execute($stmt);

    // Redirection ou message de succès
    header('Location: results.php');
    exit;
}

// Récupération des questions du QCM
$query = "SELECT * FROM questions INNER JOIN qcm ON questions.id_qcm = qcm.id_qcm";
$requete = mysqli_query($conn, $query);
?>
<?php include 'includes/header.php'; ?>

<h1>Répondez aux questions</h1>
<form action="" method="post">
    <?php while($res = mysqli_fetch_assoc($requete)): ?>
        <?php extract($res); ?>
        <div class="t1" style="padding: 10px">
            <h4><?= $question ?></h4>
            <input type="radio" name="choix<?= $id_question ?>" value="1" required> <?= $choix_1 ?><br>
            <input type="radio" name="choix<?= $id_question ?>" value="2" required> <?= $choix_2 ?><br>
            <input type="radio" name="choix<?= $id_question ?>" value="3" required> <?= $choix_3 ?><br>
            <input type="hidden" name="id_qcm" value="<?= $id_qcm ?>">
        </div>
    <?php endwhile; ?>
    <input type="submit" value="Soumettre">
</form>

<?php include 'includes/footer.php'; ?>






