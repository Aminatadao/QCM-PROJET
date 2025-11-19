<?php
include 'includes/config.php';
include 'includes/fonction.php';
is_authenticated();

$query = "SELECT * FROM qcm";
$result = mysqli_query($conn, $query);
?>

<?php include 'includes/header.php'; ?>
<h1>Liste des QCM</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Date de création</th>
        <th>Actions</th>
    </tr>
    <?php while ($qcm = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $qcm['id_qcm']; ?></td>
            <td><a href="question.php?id_qcm=<?php echo $qcm['id_qcm']; ?>"><?php echo $qcm['titre']; ?></a></td>
            <td><?php echo $qcm['date_creation']; ?></td>
            <td>
                <a href="edit_qcm.php?id_qcm=<?php echo $qcm['id_qcm']; ?>">Modifier</a> | 
                <a href="delete_qcm.php?id_qcm=<?php echo $qcm['id_qcm']; ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce QCM ?');">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<?php include 'includes/footer.php'; ?>








