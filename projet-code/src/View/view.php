<?php

function afficherVue(string $vue, array $donnees = []): void
{
    extract($donnees, EXTR_SKIP);
    $titre = $titre ?? 'Application de covoiturage';
    $pageCourante = $pageCourante ?? '';

    ob_start();
    require __DIR__ . '/../../views/' . $vue . '.php';
    $contenu = ob_get_clean();

    require __DIR__ . '/../../views/layout.php';
}
