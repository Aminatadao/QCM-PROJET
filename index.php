<?php
session_start();
if (isset($_SESSION['user_id'])) {
    // Si l'utilisateur est déjà connecté, on le redirige vers le tableau de bord
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/header.php'; ?>
<h1>Bienvenue sur le serveur de QCM</h1>
<p>Connectez-vous ou inscrivez-vous pour accéder au système.</p>

<div class="actions">
    <a href="login.php" class="btn">Se connecter</a>
    <a href="register.php" class="btn">S'inscrire</a>
</div>

<?php include 'includes/footer.php';?>