<?php
$lieux = $lieux ?? [];
$classes = $classes ?? [];
$motifs = $motifs ?? [
    'examen' => 'Examen',
    'forum' => 'Forum',
    'salon' => 'Salon',
    'autre' => 'Autre',
];
$valeurs = $valeurs ?? [];
$erreurs = $erreurs ?? [];

$valLibelle = $valeurs['libelle'] ?? '';
$valDateEvenement = $valeurs['date_evenement'] ?? '';
$valHeureEvenement = $valeurs['heure_evenement'] ?? '';
$valLieuId = $valeurs['lieu_id'] ?? '';
$valMotif = $valeurs['motif'] ?? '';
$valPrecisionMotif = $valeurs['precision_motif'] ?? '';
$valPointRendezVous = $valeurs['point_rendez_vous'] ?? '';
$valDateDepart = $valeurs['date_depart'] ?? '';
$valHeureDepart = $valeurs['heure_depart'] ?? '';
$valDateDepartModifiee = $valeurs['date_depart_modifiee'] ?? '0';
$valPlacesProposees = $valeurs['places_proposees'] ?? '';
$valHeureRetour = $valeurs['heure_retour_envisagee'] ?? '';
$valClasseId = $valeurs['classe_id'] ?? '';
$valCommentaire = $valeurs['commentaire'] ?? '';

$erreurDateDepart = isset($erreurs['date_depart']) || isset($erreurs['depart']);
$erreurHeureDepart = isset($erreurs['heure_depart']) || isset($erreurs['depart']);
?>
<section aria-labelledby="titre-publication">
    <h1 id="titre-publication">Publier une offre</h1>
    <p class="section-intro">Proposez un trajet aller depuis un point de rendez-vous jusqu’au lieu de votre événement.</p>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger" role="alert">
            <p><strong>La publication a été refusée. Veuillez corriger les champs indiqués ci-dessous.</strong></p>
        </div>
    <?php endif; ?>

    <form action="index.php?action=publier_offre" method="post" id="form-publication-offre" novalidate>
        <input
            type="hidden"
            id="date_depart_modifiee"
            name="date_depart_modifiee"
            value="<?= htmlspecialchars((string) $valDateDepartModifiee, ENT_QUOTES, 'UTF-8') ?>"
        >

        <h2 class="form-section-title">Événement</h2>

        <div class="form-group form-full<?= isset($erreurs['libelle']) ? ' has-error' : '' ?>">
            <label for="libelle">Titre de l’offre <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="text"
                id="libelle"
                name="libelle"
                value="<?= htmlspecialchars((string) $valLibelle, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Exemple : Salon de l’étudiant"
                required
                aria-describedby="aide-libelle<?= isset($erreurs['libelle']) ? ' erreur-libelle' : '' ?>"
                <?= isset($erreurs['libelle']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            >
            <small id="aide-libelle" class="help-text">60 caractères maximum.</small>
            <?php if (isset($erreurs['libelle'])): ?>
                <span id="erreur-libelle" class="error-message" role="alert"><?= htmlspecialchars($erreurs['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= isset($erreurs['date_evenement']) ? ' has-error' : '' ?>">
            <label for="date_evenement">Date de l’événement <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="date"
                id="date_evenement"
                name="date_evenement"
                value="<?= htmlspecialchars((string) $valDateEvenement, ENT_QUOTES, 'UTF-8') ?>"
                required
                <?= isset($erreurs['date_evenement']) ? 'class="is-invalid" aria-invalid="true" aria-describedby="erreur-date-evenement"' : '' ?>
            >
            <?php if (isset($erreurs['date_evenement'])): ?>
                <span id="erreur-date-evenement" class="error-message" role="alert"><?= htmlspecialchars($erreurs['date_evenement'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= isset($erreurs['heure_evenement']) ? ' has-error' : '' ?>">
            <label for="heure_evenement">Heure de l’événement <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="time"
                id="heure_evenement"
                name="heure_evenement"
                value="<?= htmlspecialchars((string) $valHeureEvenement, ENT_QUOTES, 'UTF-8') ?>"
                required
                aria-describedby="aide-heure-evenement<?= isset($erreurs['heure_evenement']) ? ' erreur-heure-evenement' : '' ?>"
                <?= isset($erreurs['heure_evenement']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            >
            <small id="aide-heure-evenement" class="help-text">Heure de début ou de convocation (heure du lycée).</small>
            <?php if (isset($erreurs['heure_evenement'])): ?>
                <span id="erreur-heure-evenement" class="error-message" role="alert"><?= htmlspecialchars($erreurs['heure_evenement'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group form-full<?= isset($erreurs['lieu_id']) ? ' has-error' : '' ?>">
            <label for="lieu_id">Lieu de l’événement <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <div class="search-select-group">
                <label for="recherche_lieu" class="sr-only">Rechercher un lieu</label>
                <input
                    type="search"
                    id="recherche_lieu"
                    class="search-filter-input"
                    placeholder="Filtrer les lieux par nom, commune ou adresse…"
                    autocomplete="off"
                >
                <select
                    id="lieu_id"
                    name="lieu_id"
                    required
                    <?= isset($erreurs['lieu_id']) ? 'class="is-invalid" aria-invalid="true" aria-describedby="erreur-lieu"' : '' ?>
                >
                    <option value="">-- Choisir un lieu --</option>
                    <?php foreach ($lieux as $lieu): ?>
                        <?php
                        $adresseLieu = trim((string) ($lieu['adresse'] ?? ''));
                        $libelleOptionLieu = $lieu['nom'] . ', ' . $lieu['commune'];
                        if ($adresseLieu !== '') {
                            $libelleOptionLieu .= ' — ' . $adresseLieu;
                        }
                        $texteRechercheLieu = trim($lieu['nom'] . ' ' . $lieu['commune'] . ' ' . $adresseLieu);
                        $estSelectionne = (string) $valLieuId !== '' && (string) $valLieuId === (string) $lieu['id'];
                        ?>
                        <option
                            value="<?= (int) $lieu['id'] ?>"
                            data-recherche="<?= htmlspecialchars($texteRechercheLieu, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $estSelectionne ? 'selected' : '' ?>
                        ><?= htmlspecialchars($libelleOptionLieu, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (isset($erreurs['lieu_id'])): ?>
                <span id="erreur-lieu" class="error-message" role="alert"><?= htmlspecialchars($erreurs['lieu_id'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= isset($erreurs['motif']) ? ' has-error' : '' ?>">
            <label for="motif">Motif <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <select
                id="motif"
                name="motif"
                required
                <?= isset($erreurs['motif']) ? 'class="is-invalid" aria-invalid="true" aria-describedby="erreur-motif"' : '' ?>
            >
                <option value="">-- Choisir un motif --</option>
                <?php foreach ($motifs as $codeMotif => $libelleMotif): ?>
                    <option
                        value="<?= htmlspecialchars($codeMotif, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $valMotif === $codeMotif ? 'selected' : '' ?>
                    ><?= htmlspecialchars($libelleMotif, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs['motif'])): ?>
                <span id="erreur-motif" class="error-message" role="alert"><?= htmlspecialchars($erreurs['motif'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= isset($erreurs['precision_motif']) ? ' has-error' : '' ?>" id="groupe-precision-motif">
            <label for="precision_motif">Précision du motif <span class="champ-obligatoire" id="etoile-precision-motif" aria-hidden="true">*</span></label>
            <input
                type="text"
                id="precision_motif"
                name="precision_motif"
                value="<?= htmlspecialchars((string) $valPrecisionMotif, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Exemple : Visite d’entreprise"
                aria-describedby="aide-precision-motif<?= isset($erreurs['precision_motif']) ? ' erreur-precision-motif' : '' ?>"
                <?= isset($erreurs['precision_motif']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            >
            <small id="aide-precision-motif" class="help-text">Obligatoire si « Autre » est choisi (200 caractères maximum).</small>
            <?php if (isset($erreurs['precision_motif'])): ?>
                <span id="erreur-precision-motif" class="error-message" role="alert"><?= htmlspecialchars($erreurs['precision_motif'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <h2 class="form-section-title">Trajet aller</h2>

        <div class="form-group form-full<?= isset($erreurs['point_rendez_vous']) ? ' has-error' : '' ?>">
            <label for="point_rendez_vous">Point de rendez-vous <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="text"
                id="point_rendez_vous"
                name="point_rendez_vous"
                value="<?= htmlspecialchars((string) $valPointRendezVous, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Exemple : Devant l’entrée principale du lycée"
                required
                aria-describedby="aide-point-rdv<?= isset($erreurs['point_rendez_vous']) ? ' erreur-point-rdv' : '' ?>"
                <?= isset($erreurs['point_rendez_vous']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            >
            <small id="aide-point-rdv" class="help-text">250 caractères maximum.</small>
            <?php if (isset($erreurs['point_rendez_vous'])): ?>
                <span id="erreur-point-rdv" class="error-message" role="alert"><?= htmlspecialchars($erreurs['point_rendez_vous'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= $erreurDateDepart ? ' has-error' : '' ?>">
            <label for="date_depart">Date de départ <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="date"
                id="date_depart"
                name="date_depart"
                value="<?= htmlspecialchars((string) $valDateDepart, ENT_QUOTES, 'UTF-8') ?>"
                required
                <?= $erreurDateDepart ? 'class="is-invalid" aria-invalid="true"' : '' ?>
                <?php if (isset($erreurs['date_depart']) || isset($erreurs['depart'])): ?>
                    aria-describedby="<?= trim((isset($erreurs['date_depart']) ? 'erreur-date-depart ' : '') . (isset($erreurs['depart']) ? 'erreur-depart' : '')) ?>"
                <?php endif; ?>
            >
            <?php if (isset($erreurs['date_depart'])): ?>
                <span id="erreur-date-depart" class="error-message" role="alert"><?= htmlspecialchars($erreurs['date_depart'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= $erreurHeureDepart ? ' has-error' : '' ?>">
            <label for="heure_depart">Heure de départ <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="time"
                id="heure_depart"
                name="heure_depart"
                value="<?= htmlspecialchars((string) $valHeureDepart, ENT_QUOTES, 'UTF-8') ?>"
                required
                <?= $erreurHeureDepart ? 'class="is-invalid" aria-invalid="true"' : '' ?>
                <?php if (isset($erreurs['heure_depart']) || isset($erreurs['depart'])): ?>
                    aria-describedby="<?= trim((isset($erreurs['heure_depart']) ? 'erreur-heure-depart ' : '') . (isset($erreurs['depart']) ? 'erreur-depart' : '')) ?>"
                <?php endif; ?>
            >
            <?php if (isset($erreurs['heure_depart'])): ?>
                <span id="erreur-heure-depart" class="error-message" role="alert"><?= htmlspecialchars($erreurs['heure_depart'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <?php if (isset($erreurs['depart'])): ?>
            <div class="form-full">
                <span id="erreur-depart" class="error-message" role="alert"><?= htmlspecialchars($erreurs['depart'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <div class="form-group<?= isset($erreurs['places_proposees']) ? ' has-error' : '' ?>">
            <label for="places_proposees">Nombre de places <span class="champ-obligatoire" aria-hidden="true">*</span> <span class="sr-only">(obligatoire)</span></label>
            <input
                type="text"
                inputmode="numeric"
                id="places_proposees"
                name="places_proposees"
                value="<?= htmlspecialchars((string) $valPlacesProposees, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Exemple : 3"
                required
                aria-describedby="aide-places<?= isset($erreurs['places_proposees']) ? ' erreur-places' : '' ?>"
                <?= isset($erreurs['places_proposees']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            >
            <small id="aide-places" class="help-text">Places proposées aux passagers uniquement (entier supérieur à zéro).</small>
            <?php if (isset($erreurs['places_proposees'])): ?>
                <span id="erreur-places" class="error-message" role="alert"><?= htmlspecialchars($erreurs['places_proposees'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group<?= isset($erreurs['heure_retour_envisagee']) ? ' has-error' : '' ?>">
            <label for="heure_retour_envisagee">Heure de retour envisagée</label>
            <input
                type="text"
                inputmode="numeric"
                id="heure_retour_envisagee"
                name="heure_retour_envisagee"
                value="<?= htmlspecialchars((string) $valHeureRetour, ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Exemple : 17:00"
                aria-describedby="aide-heure-retour<?= isset($erreurs['heure_retour_envisagee']) ? ' erreur-heure-retour' : '' ?>"
                <?= isset($erreurs['heure_retour_envisagee']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            >
            <small id="aide-heure-retour" class="help-text">Facultative, donnée à titre indicatif (format HH:MM).</small>
            <?php if (isset($erreurs['heure_retour_envisagee'])): ?>
                <span id="erreur-heure-retour" class="error-message" role="alert"><?= htmlspecialchars($erreurs['heure_retour_envisagee'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <h2 class="form-section-title">Informations complémentaires</h2>

        <div class="form-group form-full<?= isset($erreurs['classe_id']) ? ' has-error' : '' ?>">
            <label for="classe_id">Classe</label>
            <div class="search-select-group">
                <label for="recherche_classe" class="sr-only">Rechercher une classe</label>
                <input
                    type="search"
                    id="recherche_classe"
                    class="search-filter-input"
                    placeholder="Filtrer les classes par libellé ou année scolaire…"
                    autocomplete="off"
                >
                <select
                    id="classe_id"
                    name="classe_id"
                    <?= isset($erreurs['classe_id']) ? 'class="is-invalid" aria-invalid="true" aria-describedby="erreur-classe"' : '' ?>
                >
                    <option value="" data-toujours-visible="1">Aucune classe</option>
                    <?php foreach ($classes as $classe): ?>
                        <?php
                        $anneeScolaire = trim((string) ($classe['annee_scolaire'] ?? ''));
                        $libelleOptionClasse = $classe['libelle'];
                        if ($anneeScolaire !== '') {
                            $libelleOptionClasse .= ' · ' . $anneeScolaire;
                        }
                        $texteRechercheClasse = trim($classe['libelle'] . ' ' . $anneeScolaire);
                        $estClasseSelectionnee = (string) $valClasseId !== '' && (string) $valClasseId === (string) $classe['id'];
                        ?>
                        <option
                            value="<?= (int) $classe['id'] ?>"
                            data-recherche="<?= htmlspecialchars($texteRechercheClasse, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $estClasseSelectionnee ? 'selected' : '' ?>
                        ><?= htmlspecialchars($libelleOptionClasse, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (isset($erreurs['classe_id'])): ?>
                <span id="erreur-classe" class="error-message" role="alert"><?= htmlspecialchars($erreurs['classe_id'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group form-full<?= isset($erreurs['commentaire']) ? ' has-error' : '' ?>">
            <label for="commentaire">Commentaire</label>
            <textarea
                id="commentaire"
                name="commentaire"
                rows="4"
                placeholder="Précisions utiles pour vos collègues (bagages, étape éventuelle…)"
                aria-describedby="aide-commentaire<?= isset($erreurs['commentaire']) ? ' erreur-commentaire' : '' ?>"
                <?= isset($erreurs['commentaire']) ? 'class="is-invalid" aria-invalid="true"' : '' ?>
            ><?= htmlspecialchars((string) $valCommentaire, ENT_QUOTES, 'UTF-8') ?></textarea>
            <small id="aide-commentaire" class="help-text">Facultatif, 1 000 caractères maximum.</small>
            <?php if (isset($erreurs['commentaire'])): ?>
                <span id="erreur-commentaire" class="error-message" role="alert"><?= htmlspecialchars($erreurs['commentaire'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Publier l’offre</button>
        </div>
    </form>
</section>
<script src="js/publicationOffre.js"></script>
