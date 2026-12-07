<?php

function listerClasses(PDO $connexion): array
{
    $requete = $connexion->query(
        'SELECT id, libelle, annee_scolaire
         FROM classes
         ORDER BY libelle ASC, annee_scolaire ASC, id ASC'
    );

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}
