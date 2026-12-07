<?php

function listerLieux(PDO $connexion): array
{
    $requete = $connexion->query(
        'SELECT id, nom, commune, adresse
         FROM lieux
         ORDER BY nom ASC, commune ASC, id ASC'
    );

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}
