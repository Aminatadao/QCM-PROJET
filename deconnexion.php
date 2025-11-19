<?php
// deconnexion.php
session_start(); // Démarre la session

// Détruit toutes les variables de session
session_unset();

// Détruit la session elle-même
session_destroy();

// Redirige l'utilisateur vers la page de connexion ou la page d'accueil
header('Location: index.php');
exit();
