<?php
$prenom = (string) ($prenom ?? '');
$nom = (string) ($nom ?? '');
$emailUtilisateur = (string) ($emailUtilisateur ?? '');
$telUtilisateur = (string) ($telUtilisateur ?? '');

$initialePrenom = $prenom !== '' ? mb_strtoupper(mb_substr($prenom, 0, 1, 'UTF-8'), 'UTF-8') : '';
$initialeNom = $nom !== '' ? mb_strtoupper(mb_substr($nom, 0, 1, 'UTF-8'), 'UTF-8') : '';
$initiales = ($initialePrenom . $initialeNom) !== '' ? ($initialePrenom . $initialeNom) : 'EN';

$telFormate = preg_match('/^\d{10}$/', $telUtilisateur) === 1
    ? trim(chunk_split($telUtilisateur, 2, ' '))
    : $telUtilisateur;
?>
<div class="dashboard-page">
    <!-- En-tête du tableau de bord enseignant -->
    <section class="dashboard-banner" aria-labelledby="titre-accueil">
        <div class="dashboard-banner-main">
            <div class="dashboard-avatar" aria-hidden="true">
                <?= htmlspecialchars($initiales, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <div class="dashboard-welcome">
                <div class="dashboard-status-pill">
                    <span class="dashboard-status-dot" aria-hidden="true"></span>
                    <span>Espace enseignant connecté</span>
                </div>
                <h1 id="titre-accueil">Bonjour, <?= htmlspecialchars(trim($prenom . ' ' . $nom), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="dashboard-subtitle">Gérez vos propositions de trajets et préparez vos prochains déplacements académiques.</p>
            </div>
        </div>

        <div class="dashboard-banner-actions">
            <a href="index.php?action=publier_offre" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                <span>Publier une offre</span>
            </a>
        </div>
    </section>

    <!-- Grille principale de l'espace connecté -->
    <div class="dashboard-grid">
        <div class="dashboard-main-col">
            <!-- Carte d'action rapide : Publier une offre -->
            <div class="dashboard-panel dashboard-cta-panel">
                <div class="dashboard-cta-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"></path>
                        <circle cx="7" cy="17" r="2"></circle>
                        <path d="M9 17h6"></path>
                        <circle cx="17" cy="17" r="2"></circle>
                    </svg>
                </div>
                <div class="dashboard-cta-body">
                    <h2>Vous prévoyez un déplacement prochainement ?</h2>
                    <p>Proposez vos places libres pour un trajet aller vers un examen, un salon, un forum ou une visite professionnelle.</p>
                    <a href="index.php?action=publier_offre" class="dashboard-link-arrow">
                        <span>Ouvrir le formulaire de publication</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Section Offres à venir -->
            <div class="dashboard-panel">
                <div class="dashboard-panel-header">
                    <div>
                        <h2>Offres de covoiturage</h2>
                        <p>Trajets proposés par les enseignants de l’établissement</p>
                    </div>
                    <span class="dashboard-chip">Bientôt disponible</span>
                </div>

                <div class="dashboard-empty-state">
                    <div class="dashboard-empty-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <h3>Consultation des offres à venir en préparation</h3>
                    <p>La liste des offres de covoiturage sera disponible prochainement dans cet espace. Vous pouvez d’ores et déjà enregistrer vos propres offres de trajet.</p>
                    <a href="index.php?action=publier_offre" class="btn btn-secondary">Publier une première offre</a>
                </div>
            </div>
        </div>

        <!-- Colonne latérale : Fiche profil de l'enseignant -->
        <aside class="dashboard-side-col" aria-label="Informations de mon compte">
            <div class="dashboard-panel dashboard-profile-panel">
                <div class="dashboard-panel-header">
                    <div>
                        <h2>Mon profil</h2>
                        <p>Coordonnées associées à vos offres</p>
                    </div>
                </div>

                <dl class="dashboard-profile-list">
                    <div class="dashboard-profile-item">
                        <dt>Nom</dt>
                        <dd><?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>

                    <div class="dashboard-profile-item">
                        <dt>Prénom</dt>
                        <dd><?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>

                    <div class="dashboard-profile-item">
                        <dt>Adresse électronique</dt>
                        <dd><?= htmlspecialchars($emailUtilisateur, ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>

                    <div class="dashboard-profile-item">
                        <dt>Téléphone</dt>
                        <dd><?= htmlspecialchars($telFormate, ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                </dl>

                <div class="dashboard-profile-footer">
                    <a href="index.php?action=deconnexion" class="dashboard-logout-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Fermer ma session</span>
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>
