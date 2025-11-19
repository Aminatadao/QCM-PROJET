<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

$user_id = $_SESSION['user_id'];
$query = "SELECT qcm.titre, soumission_qcm.date_soumission, soumission_qcm.score 
          FROM soumission_qcm 
          JOIN qcm ON soumission_qcm.id_qcm = qcm.id_qcm 
          WHERE soumission_qcm.id_etudiant = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<?php include 'includes/header.php'; ?>

<h1>Mes Résultats</h1>
<table>
    <tr>
        <th>Titre du QCM</th>
        <th>Date</th>
        <th>Score</th>
    </tr>
    <?php while ($resultat = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $resultat['titre']; ?></td>
            <td><?php echo $resultat['date_soumission']; ?></td>
            <td><?php echo $resultat['score']; ?>/100</td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include 'includes/footer.php'; ?>
