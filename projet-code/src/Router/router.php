<?php

require_once __DIR__ . '/../View/view.php';
require_once __DIR__ . '/../Controller/bienvenueControleur.php';
require_once __DIR__ . '/../Controller/inscriptionControleur.php';
require_once __DIR__ . '/../Controller/connexionControleur.php';
require_once __DIR__ . '/../Controller/accueilControleur.php';
require_once __DIR__ . '/../Controller/deconnexionControleur.php';
require_once __DIR__ . '/../Controller/offreControleur.php';

function afficherErreur404(string $action = ''): void
{
    http_response_code(404);
    afficherVue('errors/404', [
        'titre' => '404 — Page introuvable',
        'pageCourante' => '',
        'action' => $action,
    ]);
}

function afficherErreur405(array $methodesAutorisees = [], string $methode = ''): void
{
    http_response_code(405);

    if ($methodesAutorisees !== []) {
        header('Allow: ' . implode(', ', $methodesAutorisees));
    }

    afficherVue('errors/405', [
        'titre' => '405 — Méthode non autorisée',
        'pageCourante' => '',
        'methodesAutorisees' => $methodesAutorisees,
        'methode' => $methode,
    ]);
}

function routerRequete(PDO $connexion): void
{
    $routes = require __DIR__ . '/../../config/routes.php';
    $action = $_GET['action'] ?? 'bienvenue';
    $methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if (!is_string($action) || !array_key_exists($action, $routes)) {
        afficherErreur404(is_string($action) ? $action : '');
        return;
    }

    if (!in_array($methode, $routes[$action], true)) {
        afficherErreur405($routes[$action], $methode);
        return;
    }

    match ($action) {
        'bienvenue' => afficherBienvenue($connexion),
        'inscription', 'creer-compte' => gererInscription($connexion),
        'connexion' => gererConnexion($connexion),
        'accueil' => afficherAccueil($connexion),
        'deconnexion' => gererDeconnexion(),
        'publier_offre' => publierOffre($connexion),
        'confirmation_offre' => confirmerOffre($connexion),
    };
}
