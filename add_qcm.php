<?php
include 'includes/config.php';  
include 'includes/fonction.php';  
is_authenticated();  

// verifie si poste est execu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $titre = $_POST['titre'];  


    $id_admin = $_SESSION['user_id'];  

    // Requête SQL pour insérer un nouveau QCM dans la table `qcm`
    $query = "INSERT INTO qcm (titre, id_admin) VALUES (?, ?)";  
    $stmt = mysqli_prepare($conn, $query);  
    mysqli_stmt_bind_param($stmt, "si", $titre, $id_admin); 
    if (mysqli_stmt_execute($stmt)) {  
        $success = "QCM ajouté avec succès.";  
    } else {
        $error = "Erreur lors de l'ajout du QCM.";  
    }
}
?>

<?php include 'includes/header.php'; ?> 

<h1>Ajouter un QCM</h1>

<!-- Formulaire  ajout un QCM -->
<form method="POST">
    <label>Titre du QCM</label>  
    <input type="text" name="titre" required>  
    <button type="submit">Ajouter</button>  
</form>

<?php 

if (isset($success)) echo "<p>$success</p>"; 


if (isset($error)) echo "<p>$error</p>"; 
?>

<?php include 'includes/footer.php'; ?>  


