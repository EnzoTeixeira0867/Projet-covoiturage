<?php
$offre = $offre ?? [];
$lieu = $offre['lieu'] ?? ['nom' => '', 'commune' => '', 'adresse' => null];
$classe = $offre['classe'] ?? null;
$adresseLieu = trim((string) ($lieu['adresse'] ?? ''));
$places = (int) ($offre['places_proposees'] ?? 0);
$libelleMotif = (string) ($offre['motif_libelle'] ?? '');
$precisionMotif = trim((string) ($offre['precision_motif'] ?? ''));

if ($precisionMotif !== '') {
    $affichageMotif = $libelleMotif . ' · ' . $precisionMotif;
} else {
    $affichageMotif = $libelleMotif;
}

$affichageClasse = null;
if (is_array($classe) && trim((string) ($classe['libelle'] ?? '')) !== '') {
    $affichageClasse = trim((string) $classe['libelle']);
    $anneeScolaire = trim((string) ($classe['annee_scolaire'] ?? ''));
    if ($anneeScolaire !== '') {
        $affichageClasse .= ' · ' . $anneeScolaire;
    }
}

$heureRetourAffichage = $offre['heure_retour_affichage'] ?? ($offre['heure_retour_envisagee'] ?? null);
$commentaire = trim((string) ($offre['commentaire'] ?? ''));
?>
<section aria-labelledby="titre-confirmation">
    <h1 id="titre-confirmation"><?= htmlspecialchars((string) ($offre['libelle'] ?? 'Offre publiée'), ENT_QUOTES, 'UTF-8') ?></h1>

    <div class="alert alert-success" role="status">
        <p>Votre offre de covoiturage a été enregistrée et publiée avec succès.</p>
    </div>

    <div class="profil-card recap-offre-card">
        <h2>Récapitulatif du trajet</h2>
        <dl class="profil-details recap-offre-details">
            <div class="profil-row">
                <dt>Titre de l’offre</dt>
                <dd><?= htmlspecialchars((string) ($offre['libelle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <?php if (!empty($offre['conducteur'])): ?>
                <div class="profil-row">
                    <dt>Conducteur</dt>
                    <dd><?= htmlspecialchars((string) $offre['conducteur'], ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
            <?php endif; ?>

            <div class="profil-row">
                <dt>Départ (heure du lycée)</dt>
                <dd><?= htmlspecialchars((string) ($offre['depart_affichage'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="profil-row">
                <dt>Événement (heure du lycée)</dt>
                <dd><?= htmlspecialchars((string) ($offre['evenement_affichage'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="profil-row">
                <dt>Lieu de l’événement</dt>
                <dd>
                    <?= htmlspecialchars($lieu['nom'] . ', ' . $lieu['commune'], ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($adresseLieu !== ''): ?>
                        <span class="recap-subline"><?= htmlspecialchars($adresseLieu, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </dd>
            </div>

            <div class="profil-row">
                <dt>Motif</dt>
                <dd><?= htmlspecialchars($affichageMotif, ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="profil-row">
                <dt>Point de rendez-vous</dt>
                <dd><?= htmlspecialchars((string) ($offre['point_rendez_vous'] ?? ''), ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="profil-row">
                <dt>Places proposées</dt>
                <dd><?= $places ?> <?= $places > 1 ? 'places passagers' : 'place passager' ?></dd>
            </div>

            <?php if ($heureRetourAffichage !== null && trim((string) $heureRetourAffichage) !== ''): ?>
                <div class="profil-row">
                    <dt>Heure de retour envisagée</dt>
                    <dd><?= htmlspecialchars((string) $heureRetourAffichage, ENT_QUOTES, 'UTF-8') ?> <span class="recap-indicatif">(à titre indicatif)</span></dd>
                </div>
            <?php endif; ?>

            <?php if ($affichageClasse !== null): ?>
                <div class="profil-row">
                    <dt>Classe</dt>
                    <dd><?= htmlspecialchars($affichageClasse, ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
            <?php endif; ?>

            <?php if ($commentaire !== ''): ?>
                <div class="profil-row recap-row-full">
                    <dt>Commentaire</dt>
                    <dd class="recap-commentaire"><?= nl2br(htmlspecialchars($commentaire, ENT_QUOTES, 'UTF-8')) ?></dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>

    <div class="form-actions confirmation-actions">
        <a href="index.php?action=publier_offre" class="btn btn-primary">Publier une autre offre</a>
        <a href="index.php?action=accueil" class="btn btn-secondary">Retour à l’espace enseignant</a>
    </div>
</section>
