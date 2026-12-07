<?php

require_once __DIR__ . '/../View/view.php';
require_once __DIR__ . '/connexionControleur.php';

function afficherAccueil(PDO $connexion): void
{
    exigerConnexion();

    $utilisateur = utilisateurConnecte();

    afficherVue('accueil/index', [
        'titre' => 'Espace enseignant — Covoiturage',
        'pageCourante' => 'accueil',
        'utilisateur' => $utilisateur,
        'prenom' => $utilisateur['prenom'],
        'nom' => $utilisateur['nom'],
        'emailUtilisateur' => $utilisateur['email'],
        'telUtilisateur' => $utilisateur['tel'],
    ]);
}
