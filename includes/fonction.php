<?php
// fonction.php : Fonctions utiles

// Vérification de l'authentification
function is_authenticated() {
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

// Fonction pour vérifier si l'utilisateur est un enseignant
function is_teacher() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'enseignant') {
        header('Location: index.php'); 
        exit();
    }
}
// Redirige vers la page d'accueil si l'utilisateur n'est pas un enseignant

// Récupérer les données de l'utilisateur connecté
function get_user_data($conn, $user_id) {
    $query = "SELECT * FROM personne WHERE id_user = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}
?>
