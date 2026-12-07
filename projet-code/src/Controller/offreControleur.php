<?php

require_once __DIR__ . '/../View/view.php';
require_once __DIR__ . '/connexionControleur.php';
require_once __DIR__ . '/../Model/Repository/lieuRepository.php';
require_once __DIR__ . '/../Model/Repository/classeRepository.php';
require_once __DIR__ . '/../Model/Repository/offreRepository.php';

function lireChampPost(string $cle): string
{
    $valeur = $_POST[$cle] ?? '';

    return is_string($valeur) ? $valeur : '';
}

function validerDateCalendrier(string $date): bool
{
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parties) !== 1) {
        return false;
    }

    return checkdate((int) $parties[2], (int) $parties[3], (int) $parties[1]);
}

function normaliserHeureSaisie(string $heure): ?string
{
    $heure = trim($heure);

    if (preg_match('/^(\d{1,2}):(\d{2})(?::00)?$/', $heure, $parties) === 1) {
        $heures = (int) $parties[1];
        $minutes = (int) $parties[2];
    } elseif (preg_match('/^(\d{1,2})\s*[hH]\s*(\d{0,2})$/', $heure, $parties) === 1) {
        $heures = (int) $parties[1];
        $minutes = $parties[2] === '' ? 0 : (int) $parties[2];
    } else {
        return null;
    }

    if ($heures < 0 || $heures > 23 || $minutes < 0 || $minutes > 59) {
        return null;
    }

    return sprintf('%02d:%02d', $heures, $minutes);
}

function formaterHoraireLycee(DateTimeImmutable $dateHeure): string
{
    $heures = (int) $dateHeure->format('G');
    $minutes = $dateHeure->format('i');

    if ($minutes === '00') {
        return sprintf('%s à %d h', $dateHeure->format('d/m/Y'), $heures);
    }

    return sprintf('%s à %d h %s', $dateHeure->format('d/m/Y'), $heures, $minutes);
}

function formaterHeureCourte(string $heure): string
{
    [$h, $m] = explode(':', $heure);
    $heures = (int) $h;

    return $m === '00' ? sprintf('%d h', $heures) : sprintf('%d h %s', $heures, $m);
}

function publierOffre(PDO $connexion): void
{
    $enseignantId = verifierConnexion();

    $lieux = listerLieux($connexion);
    $classes = listerClasses($connexion);

    $motifsAutorises = [
        'examen' => 'Examen',
        'forum' => 'Forum',
        'salon' => 'Salon',
        'autre' => 'Autre',
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        afficherVue('offres/publication', [
            'titre' => 'Publier une offre — Covoiturage',
            'pageCourante' => 'publier_offre',
            'lieux' => $lieux,
            'classes' => $classes,
            'motifs' => $motifsAutorises,
            'valeurs' => [],
            'erreurs' => [],
        ]);
        return;
    }

    $valeurs = [
        'libelle' => lireChampPost('libelle'),
        'date_evenement' => lireChampPost('date_evenement'),
        'heure_evenement' => lireChampPost('heure_evenement'),
        'lieu_id' => lireChampPost('lieu_id'),
        'motif' => lireChampPost('motif'),
        'precision_motif' => lireChampPost('precision_motif'),
        'point_rendez_vous' => lireChampPost('point_rendez_vous'),
        'date_depart' => lireChampPost('date_depart'),
        'heure_depart' => lireChampPost('heure_depart'),
        'date_depart_modifiee' => lireChampPost('date_depart_modifiee'),
        'places_proposees' => lireChampPost('places_proposees'),
        'heure_retour_envisagee' => lireChampPost('heure_retour_envisagee'),
        'classe_id' => lireChampPost('classe_id'),
        'commentaire' => lireChampPost('commentaire'),
    ];

    $erreurs = [];

    $lieuxParId = [];
    foreach ($lieux as $lieu) {
        $lieuxParId[(int) $lieu['id']] = $lieu;
    }

    $classesParId = [];
    foreach ($classes as $classe) {
        $classesParId[(int) $classe['id']] = $classe;
    }

    $libelle = trim($valeurs['libelle']);
    if ($libelle === '') {
        $erreurs['libelle'] = 'Le titre de l’offre est obligatoire.';
    } elseif (mb_strlen($libelle, 'UTF-8') > 60) {
        $erreurs['libelle'] = 'Le titre de l’offre ne doit pas dépasser 60 caractères.';
    }

    $dateEvenement = trim($valeurs['date_evenement']);
    $heureEvenementBrute = trim($valeurs['heure_evenement']);
    $heureEvenement = null;

    if ($dateEvenement === '') {
        $erreurs['date_evenement'] = 'La date de l’événement est obligatoire.';
    } elseif (!validerDateCalendrier($dateEvenement)) {
        $erreurs['date_evenement'] = 'Veuillez saisir une date d’événement valide.';
    }

    if ($heureEvenementBrute === '') {
        $erreurs['heure_evenement'] = 'L’heure de l’événement est obligatoire.';
    } else {
        $heureEvenement = normaliserHeureSaisie($heureEvenementBrute);
        if ($heureEvenement === null) {
            $erreurs['heure_evenement'] = 'Veuillez saisir une heure d’événement valide.';
        }
    }

    $lieuIdBrut = trim($valeurs['lieu_id']);
    $lieuSelectionne = null;
    $lieuId = null;

    if ($lieuIdBrut === '') {
        $erreurs['lieu_id'] = 'Le lieu de l’événement est obligatoire.';
    } elseif (preg_match('/^[1-9][0-9]*$/', $lieuIdBrut) !== 1 || !isset($lieuxParId[(int) $lieuIdBrut])) {
        $erreurs['lieu_id'] = 'Veuillez choisir un lieu valide dans la liste.';
    } else {
        $lieuId = (int) $lieuIdBrut;
        $lieuSelectionne = $lieuxParId[$lieuId];
    }

    $motif = trim($valeurs['motif']);
    $precisionMotifTrim = trim($valeurs['precision_motif']);
    $precisionMotif = null;

    if ($motif === '') {
        $erreurs['motif'] = 'Le motif est obligatoire.';
    } elseif (!array_key_exists($motif, $motifsAutorises)) {
        $erreurs['motif'] = 'Veuillez choisir un motif valide.';
    } elseif ($motif === 'autre') {
        if ($precisionMotifTrim === '') {
            $erreurs['precision_motif'] = 'Veuillez préciser le motif lorsque vous choisissez « Autre ».';
        } elseif (mb_strlen($precisionMotifTrim, 'UTF-8') > 200) {
            $erreurs['precision_motif'] = 'La précision du motif ne doit pas dépasser 200 caractères.';
        } else {
            $precisionMotif = $precisionMotifTrim;
        }
    }

    $pointRendezVous = trim($valeurs['point_rendez_vous']);
    if ($pointRendezVous === '') {
        $erreurs['point_rendez_vous'] = 'Le point de rendez-vous est obligatoire.';
    } elseif (mb_strlen($pointRendezVous, 'UTF-8') > 250) {
        $erreurs['point_rendez_vous'] = 'Le point de rendez-vous ne doit pas dépasser 250 caractères.';
    }

    $dateDepart = trim($valeurs['date_depart']);
    $heureDepartBrute = trim($valeurs['heure_depart']);
    $heureDepart = null;

    if ($dateDepart === '') {
        $erreurs['date_depart'] = 'La date de départ est obligatoire.';
    } elseif (!validerDateCalendrier($dateDepart)) {
        $erreurs['date_depart'] = 'Veuillez saisir une date de départ valide.';
    }

    if ($heureDepartBrute === '') {
        $erreurs['heure_depart'] = 'L’heure de départ est obligatoire.';
    } else {
        $heureDepart = normaliserHeureSaisie($heureDepartBrute);
        if ($heureDepart === null) {
            $erreurs['heure_depart'] = 'Veuillez saisir une heure de départ valide.';
        }
    }

    $dtEvenementLocal = null;
    $dtDepartLocal = null;
    $dtEvenementUtc = null;
    $dtDepartUtc = null;

    if (
        !isset($erreurs['date_evenement']) &&
        !isset($erreurs['heure_evenement']) &&
        !isset($erreurs['date_depart']) &&
        !isset($erreurs['heure_depart'])
    ) {
        $fuseauLycee = new DateTimeZone('Europe/Paris');
        $fuseauUtc = new DateTimeZone('UTC');

        $dtEvenementLocal = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i',
            $dateEvenement . ' ' . $heureEvenement,
            $fuseauLycee
        );
        $dtDepartLocal = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i',
            $dateDepart . ' ' . $heureDepart,
            $fuseauLycee
        );

        if ($dtEvenementLocal === false) {
            $erreurs['date_evenement'] = 'La date et l’heure de l’événement sont invalides.';
        }
        if ($dtDepartLocal === false) {
            $erreurs['date_depart'] = 'La date et l’heure du départ sont invalides.';
        }

        if ($dtEvenementLocal instanceof DateTimeImmutable && $dtDepartLocal instanceof DateTimeImmutable) {
            $maintenantUtc = new DateTimeImmutable('now', $fuseauUtc);
            $dtEvenementUtc = $dtEvenementLocal->setTimezone($fuseauUtc);
            $dtDepartUtc = $dtDepartLocal->setTimezone($fuseauUtc);

            if ($dtDepartUtc <= $maintenantUtc || $dtDepartUtc >= $dtEvenementUtc) {
                $erreurs['depart'] = 'Le départ doit être dans le futur et précéder l’événement.';
            }
        }
    }

    $placesBrutes = trim($valeurs['places_proposees']);
    $placesProposees = null;

    if ($placesBrutes === '') {
        $erreurs['places_proposees'] = 'Le nombre de places est obligatoire.';
    } elseif (preg_match('/^[1-9][0-9]*$/', $placesBrutes) !== 1) {
        $erreurs['places_proposees'] = 'Veuillez saisir un nombre entier supérieur à zéro.';
    } else {
        $placesProposees = (int) $placesBrutes;
    }

    $heureRetourBrute = trim($valeurs['heure_retour_envisagee']);
    $heureRetour = null;

    if ($heureRetourBrute !== '') {
        $heureRetour = normaliserHeureSaisie($heureRetourBrute);
        if ($heureRetour === null) {
            $erreurs['heure_retour_envisagee'] = 'Veuillez saisir une heure valide (ex. 17:00) ou laisser ce champ vide.';
        }
    }

    $classeIdBrut = trim($valeurs['classe_id']);
    $classeSelectionnee = null;
    $classeId = null;

    if ($classeIdBrut !== '') {
        if (preg_match('/^[1-9][0-9]*$/', $classeIdBrut) !== 1 || !isset($classesParId[(int) $classeIdBrut])) {
            $erreurs['classe_id'] = 'Veuillez choisir une classe valide ou laisser « Aucune classe ».';
        } else {
            $classeId = (int) $classeIdBrut;
            $classeSelectionnee = $classesParId[$classeId];
        }
    }

    $commentaireTrim = trim($valeurs['commentaire']);
    $commentaire = null;

    if ($commentaireTrim !== '') {
        if (mb_strlen($commentaireTrim, 'UTF-8') > 1000) {
            $erreurs['commentaire'] = 'Le commentaire ne doit pas dépasser 1 000 caractères.';
        } else {
            $commentaire = $commentaireTrim;
        }
    }

    if ($erreurs !== []) {
        afficherVue('offres/publication', [
            'titre' => 'Publier une offre — Covoiturage',
            'pageCourante' => 'publier_offre',
            'lieux' => $lieux,
            'classes' => $classes,
            'motifs' => $motifsAutorises,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ]);
        return;
    }

    $offreAInserer = [
        'libelle' => $libelle,
        'enseignant_id' => $enseignantId,
        'lieu_id' => $lieuId,
        'classe_id' => $classeId,
        'evenement_le' => $dtEvenementUtc->format('Y-m-d H:i:s'),
        'depart_le' => $dtDepartUtc->format('Y-m-d H:i:s'),
        'point_rendez_vous' => $pointRendezVous,
        'motif' => $motif,
        'precision_motif' => $precisionMotif,
        'places_proposees' => $placesProposees,
        'heure_retour_envisagee' => $heureRetour,
        'commentaire' => $commentaire,
    ];

    $offreId = insererOffre($connexion, $offreAInserer);

    $utilisateur = utilisateurConnecte();
    $conducteur = trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? ''));

    $_SESSION['offre_publiee'] = [
        'id' => $offreId,
        'libelle' => $libelle,
        'conducteur' => $conducteur,
        'lieu' => [
            'nom' => $lieuSelectionne['nom'],
            'commune' => $lieuSelectionne['commune'],
            'adresse' => $lieuSelectionne['adresse'] ?? null,
        ],
        'evenement_affichage' => formaterHoraireLycee($dtEvenementLocal),
        'depart_affichage' => formaterHoraireLycee($dtDepartLocal),
        'motif' => $motif,
        'motif_libelle' => $motifsAutorises[$motif],
        'precision_motif' => $precisionMotif,
        'point_rendez_vous' => $pointRendezVous,
        'places_proposees' => $placesProposees,
        'heure_retour_envisagee' => $heureRetour,
        'heure_retour_affichage' => $heureRetour !== null ? formaterHeureCourte($heureRetour) : null,
        'classe' => $classeSelectionnee !== null ? [
            'libelle' => $classeSelectionnee['libelle'],
            'annee_scolaire' => $classeSelectionnee['annee_scolaire'] ?? null,
        ] : null,
        'commentaire' => $commentaire,
    ];

    header('Location: index.php?action=confirmation_offre', true, 303);
    exit;
}

function confirmerOffre(PDO $connexion): void
{
    verifierConnexion();

    if (!isset($_SESSION['offre_publiee']) || !is_array($_SESSION['offre_publiee'])) {
        header('Location: index.php?action=publier_offre');
        exit;
    }

    $recapitulatif = $_SESSION['offre_publiee'];
    unset($_SESSION['offre_publiee']);

    afficherVue('offres/confirmation', [
        'titre' => 'Offre publiée — Covoiturage',
        'pageCourante' => 'publier_offre',
        'offre' => $recapitulatif,
    ]);
}
