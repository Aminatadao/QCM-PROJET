
<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

// Activez l'affichage des erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Récupère l'id de l'enseignant (id_admin) depuis la session
$id_admin = $_SESSION['user_id'];

// 1. Récupérer la liste des QCM créés par cet enseignant
$query = "SELECT * FROM qcm WHERE id_admin = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_admin);
mysqli_stmt_execute($stmt);
$result_qcm = mysqli_stmt_get_result($stmt);
?>

<?php include 'includes/header.php'; ?>

<h1>Résultats des élèves</h1>

<?php while ($qcm = mysqli_fetch_assoc($result_qcm)): ?>
    <h2>QCM : <?php echo $qcm['titre']; ?></h2>

    <?php
    // Vérifie que l'id_qcm est valide
    $id_qcm = $qcm['id_qcm'];

    if (!empty($id_qcm)) {
        $query = "SELECT etudiants.nom, etudiants.prenom, soumission_qcm.date_soumission, soumission_qcm.score 
                  FROM soumission_qcm 
                  JOIN etudiants ON soumission_qcm.id_etudiant = etudiants.id_etudiant 
                  WHERE soumission_qcm.id_qcm = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id_qcm);
        mysqli_stmt_execute($stmt);
        $result_etudiants = mysqli_stmt_get_result($stmt);
    } else {
        echo "L'id du QCM n'est pas valide.";
        continue;
    }
    ?>

    <?php if (mysqli_num_rows($result_etudiants) > 0): ?>
        <table>
            <tr><th>Nom</th><th>Prénom</th><th>Date</th><th>Score</th></tr>
            <?php while ($resultat = mysqli_fetch_assoc($result_etudiants)): ?>
                <tr>
                    <td><?php echo $resultat['nom']; ?></td>
                    <td><?php echo $resultat['prenom']; ?></td>
                    <td><?php echo $resultat['date_soumission']; ?></td>
                    <td><?php echo $resultat['score']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Aucun élève n'a encore soumis ce QCM.</p>
    <?php endif; ?>
<?php endwhile; ?>

<?php include 'includes/footer.php'; ?>
