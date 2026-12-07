<?php
$estUtilisateurConnecte = isset($_SESSION['utilisateur']['id']);
$prenomConnecte = (string) ($_SESSION['utilisateur']['prenom'] ?? '');
?>
<div class="home-page">
    <!-- Section Héro -->
    <section class="home-hero" aria-labelledby="titre-bienvenue">
        <div class="home-hero-grid">
            <div class="home-hero-content">
                <div class="home-badge">
                    <span class="home-badge-dot" aria-hidden="true"></span>
                    <span>Plateforme académique • Lycée Louis Pergaud</span>
                </div>

                <h1 id="titre-bienvenue">Organisez vos trajets professionnels entre collègues, simplement.</h1>

                <p class="home-hero-lead">
                    Examens, jurys, forums des métiers ou salons étudiants : partagez vos déplacements au départ de Besançon avec l’équipe enseignante du lycée.
                </p>

                <div class="home-hero-actions">
                    <?php if ($estUtilisateurConnecte): ?>
                        <a href="index.php?action=accueil" class="btn btn-primary">
                            <span>Accéder à mon espace<?= $prenomConnecte !== '' ? ' (' . htmlspecialchars($prenomConnecte, ENT_QUOTES, 'UTF-8') . ')' : '' ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <a href="index.php?action=publier_offre" class="btn btn-secondary">Publier une offre</a>
                    <?php else: ?>
                        <a href="index.php?action=connexion" class="btn btn-primary">
                            <span>Se connecter</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <a href="index.php?action=inscription" class="btn btn-secondary">Créer un compte</a>
                    <?php endif; ?>
                </div>

                <ul class="home-trust-list" aria-label="Garanties de la plateforme">
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <span>Accès réservé aux enseignants</span>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Publication en moins de 2 minutes</span>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Entraide &amp; mobilité durable</span>
                    </li>
                </ul>
            </div>

            <!-- Aperçu visuel d'une offre type -->
            <div class="home-hero-preview" aria-hidden="true">
                <div class="preview-card">
                    <div class="preview-card-header">
                        <span class="preview-tag">Salon</span>
                        <span class="preview-seats">3 places disponibles</span>
                    </div>
                    <p class="preview-card-title">Salon de l’étudiant</p>
                    <p class="preview-card-meta">Classe concernée : BTS SIO2 · 2026-2027</p>

                    <div class="preview-timeline">
                        <div class="preview-step">
                            <span class="preview-dot preview-dot-start"></span>
                            <div>
                                <span class="preview-time">Départ · 08 h 00</span>
                                <span class="preview-place">Devant l’entrée principale du lycée</span>
                            </div>
                        </div>
                        <div class="preview-step">
                            <span class="preview-dot preview-dot-end"></span>
                            <div>
                                <span class="preview-time">Événement · 09 h 00</span>
                                <span class="preview-place">Parc des expositions Micropolis, Besançon</span>
                            </div>
                        </div>
                    </div>

                    <div class="preview-card-footer">
                        <div class="preview-driver">
                            <span class="preview-avatar">MM</span>
                            <div>
                                <span class="preview-driver-name">Marie Martin</span>
                                <span class="preview-driver-role">Conductrice • Retour envisagé à 17 h</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Atouts de la plateforme -->
    <div class="home-features" aria-label="Fonctionnalités clés">
        <article class="feature-card">
            <div class="feature-icon feature-icon-blue" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
            <h2>Adapté au rythme scolaire</h2>
            <p>Publiez vos départs pour les jurys d’examens, forums, salons ou rencontres partenaires avec l’heure exacte de convocation et la classe associée.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon feature-icon-emerald" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
            </div>
            <h2>Informations claires &amp; précises</h2>
            <p>Retrouvez en un coup d’œil le point de rendez-vous, l’adresse complète du lieu de l’événement, le nombre de places proposées et le retour indicatif.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon feature-icon-indigo" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
            </div>
            <h2>Communauté de confiance</h2>
            <p>L’inscription par code établissement garantit un espace privé exclusivement dédié aux personnels enseignants du Lycée Louis Pergaud.</p>
        </article>
    </div>

    <!-- Étapes de fonctionnement -->
    <div class="home-steps-bar">
        <div class="step-item">
            <span class="step-number">01</span>
            <div>
                <h3>Créez votre compte</h3>
                <p>Inscrivez-vous en quelques secondes à l’aide du code établissement.</p>
            </div>
        </div>
        <div class="step-item">
            <span class="step-number">02</span>
            <div>
                <h3>Proposez un trajet</h3>
                <p>Renseignez le lieu de l’événement, le point de départ et vos places disponibles.</p>
            </div>
        </div>
        <div class="step-item">
            <span class="step-number">03</span>
            <div>
                <h3>Voyagez entre collègues</h3>
                <p>Réduisez les frais et l’empreinte carbone de vos déplacements académiques.</p>
            </div>
        </div>
    </div>
</div>
