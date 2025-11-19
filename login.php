<?php
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];

    $query = "SELECT * FROM personne WHERE login = ? AND mdp = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $login, $mdp);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        session_start();
        $_SESSION['user_id'] = $user['id_user'];
        header('Location: dashboard.php');
    } else {
        $error = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/header.php'; ?>
<h1>Connexion</h1>
<form method="POST">
    <label>Login</label>
    <input type="text" name="login" required>
    <label>Mot de passe</label>
    <input type="password" name="mdp" required>
    <button type="submit">Se connecter</button>
</form>
<?php if (isset($error)) echo "<p>$error</p>"; ?>
<?php include 'includes/footer.php';?>

