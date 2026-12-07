<?php

require_once __DIR__ . '/../View/view.php';
require_once __DIR__ . '/../Model/Repository/authRepo.php';

function gererConnexion(PDO $connexion): void
{
    if (estConnecte()) {
        header('Location: index.php?action=accueil');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        traiterConnexion($connexion);
    } else {
        afficherFormulaireConnexion();
    }
}

function afficherFormulaireConnexion(array $erreurs = [], string $emailSaisi = ''): void
{
    afficherVue('connexion/index', [
        'titre' => 'Se connecter — Covoiturage',
        'pageCourante' => 'connexion',
        'erreurs' => $erreurs,
        'email' => $emailSaisi,
    ]);
}

function traiterConnexion(PDO $connexion): void
{
    $emailSaisi = (string) ($_POST['email'] ?? '');
    $password   = (string) ($_POST['password'] ?? '');

    $email = trim($emailSaisi);

    $erreurs = [];

    if ($email === '') {
        $erreurs['email'] = 'L\'adresse électronique est obligatoire.';
    }
    if ($password === '') {
        $erreurs['password'] = 'Le mot de passe est obligatoire.';
    }

    if ($erreurs !== []) {
        afficherFormulaireConnexion($erreurs, $emailSaisi);
        return;
    }

    $utilisateur = authentifierUtilisateur($connexion, $email, $password);

    if ($utilisateur === null) {
        $erreurs['auth'] = 'Adresse électronique ou mot de passe incorrect.';
        afficherFormulaireConnexion($erreurs, $emailSaisi);
        return;
    }

    session_regenerate_id(true);

    $_SESSION['utilisateur'] = [
        'id'     => $utilisateur['id'],
        'nom'    => $utilisateur['nom'],
        'prenom' => $utilisateur['prenom'],
        'email'  => $utilisateur['email'],
        'tel'    => $utilisateur['tel'],
    ];

    header('Location: index.php?action=accueil');
    exit;
}

function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']['id']);
}

function utilisateurConnecte(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

function exigerConnexion(): void
{
    if (!estConnecte()) {
        header('Location: index.php?action=connexion');
        exit;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    header('Pragma: no-cache');
}

function verifierConnexion(): int
{
    exigerConnexion();

    return (int) $_SESSION['utilisateur']['id'];
}
