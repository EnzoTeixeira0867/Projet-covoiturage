<?php

function insererOffre(PDO $connexion, array $offre): int
{
    $requete = $connexion->prepare(
        'INSERT INTO offres (
            libelle,
            enseignant_id,
            lieu_id,
            classe_id,
            evenement_le,
            depart_le,
            point_rendez_vous,
            motif,
            precision_motif,
            places_proposees,
            heure_retour_envisagee,
            commentaire
        ) VALUES (
            :libelle,
            :enseignant_id,
            :lieu_id,
            :classe_id,
            :evenement_le,
            :depart_le,
            :point_rendez_vous,
            :motif,
            :precision_motif,
            :places_proposees,
            :heure_retour_envisagee,
            :commentaire
        )'
    );

    $requete->bindValue(':libelle', (string) $offre['libelle'], PDO::PARAM_STR);
    $requete->bindValue(':enseignant_id', (int) $offre['enseignant_id'], PDO::PARAM_INT);
    $requete->bindValue(':lieu_id', (int) $offre['lieu_id'], PDO::PARAM_INT);

    if ($offre['classe_id'] === null) {
        $requete->bindValue(':classe_id', null, PDO::PARAM_NULL);
    } else {
        $requete->bindValue(':classe_id', (int) $offre['classe_id'], PDO::PARAM_INT);
    }

    $requete->bindValue(':evenement_le', (string) $offre['evenement_le'], PDO::PARAM_STR);
    $requete->bindValue(':depart_le', (string) $offre['depart_le'], PDO::PARAM_STR);
    $requete->bindValue(':point_rendez_vous', (string) $offre['point_rendez_vous'], PDO::PARAM_STR);
    $requete->bindValue(':motif', (string) $offre['motif'], PDO::PARAM_STR);

    if ($offre['precision_motif'] === null) {
        $requete->bindValue(':precision_motif', null, PDO::PARAM_NULL);
    } else {
        $requete->bindValue(':precision_motif', (string) $offre['precision_motif'], PDO::PARAM_STR);
    }

    $requete->bindValue(':places_proposees', (int) $offre['places_proposees'], PDO::PARAM_INT);

    if ($offre['heure_retour_envisagee'] === null) {
        $requete->bindValue(':heure_retour_envisagee', null, PDO::PARAM_NULL);
    } else {
        $requete->bindValue(':heure_retour_envisagee', (string) $offre['heure_retour_envisagee'], PDO::PARAM_STR);
    }

    if ($offre['commentaire'] === null) {
        $requete->bindValue(':commentaire', null, PDO::PARAM_NULL);
    } else {
        $requete->bindValue(':commentaire', (string) $offre['commentaire'], PDO::PARAM_STR);
    }

    $requete->execute();

    return (int) $connexion->lastInsertId();
}
