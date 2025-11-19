<?php
// config.php : Connexion à la base de données
$conn = mysqli_connect("localhost", "root", "", "qcm_pro",3308);

if (!$conn) {
    die("Échec de connexion : " . mysqli_connect_error());
}
?>