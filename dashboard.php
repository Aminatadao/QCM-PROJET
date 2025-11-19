<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

$user = get_user_data($conn, $_SESSION['user_id']);
?>

<?php include 'includes/header.php'; ?>
<h1>Bienvenue, <?php echo $user['prenom']; ?>!</h1>
<p>Statut : <?php echo ucfirst($user['statut']); ?></p>

<?php if ($user['statut'] == 'enseignant'): ?>
    <a href="add_qcm.php">Ajouter un QCM</a>
    <a href="add_question.php">Ajouter une question</a>
    <a href="view_qcm.php">Voir les QCM</a>
    <a href="results_enseignant.php">Consulter les résultats</a>
<?php else: ?>
    <a href="view_qcm.php">Accéder aux QCM</a>
    <a href="results.php">Voir mes résultats</a>
<?php endif; ?>

<?php include 'includes/footer.php';?>