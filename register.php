

<?php
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];
    $statut = $_POST['statut'];
    $email = $_POST['email'];

    $query = "INSERT INTO personne (prenom, nom, login, mdp, statut, email) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssss", $prenom, $nom, $login, $mdp, $statut, $email);

    if (mysqli_stmt_execute($stmt)) {
        $success = "Compte créé avec succès. Vous pouvez maintenant vous connecter.";
    } else {
        $error = "Erreur lors de la création du compte.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/header.php'; ?>
<h1>Inscription</h1>
<form method="POST">
    <label>Prénom</label>
    <input type="text" name="prenom" required>
    <label>Nom</label>
    <input type="text" name="nom" required>
    <label>Login</label>
    <input type="text" name="login" required>
    <label>Mot de passe</label>
    <input type="password" name="mdp" required>
    <label>Statut</label>
    <select name="statut" required>
        <option value="enseignant">Enseignant</option>
        <option value="eleve">Élève</option>
    </select>
    <label>Email</label>
    <input type="email" name="email" required>
    <button type="submit">S'inscrire</button>
</form>
<?php if (isset($success)) echo "<p>$success</p>"; ?>
<?php if (isset($error)) echo "<p>$error</p>"; ?>
<?php include 'includes/footer.php';?>

