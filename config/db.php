<?php
function connectDb()
{
    $connexion = mysqli_connect("localhost", "root", "", "boutique");
    if (!$connexion) {
        die("Erreur connexion DB");
    }
    return $connexion;
}
