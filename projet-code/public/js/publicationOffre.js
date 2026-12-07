(function () {
    'use strict';

    var champDateEvenement = document.getElementById('date_evenement');
    var champDateDepart = document.getElementById('date_depart');
    var champDateDepartModifiee = document.getElementById('date_depart_modifiee');

    var dateDepartModifiee = Boolean(
        (champDateDepartModifiee && champDateDepartModifiee.value === '1') ||
        (champDateDepart &&
            champDateEvenement &&
            champDateDepart.value !== '' &&
            champDateDepart.value !== champDateEvenement.value)
    );

    function synchroniserDateDepart() {
        if (!champDateEvenement || !champDateDepart) {
            return;
        }

        if (!dateDepartModifiee) {
            champDateDepart.value = champDateEvenement.value;
        }
    }

    function normaliserTexte(texte) {
        var chaine = String(texte || '').toLowerCase();
        if (typeof chaine.normalize === 'function') {
            chaine = chaine.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }
        return chaine.trim();
    }

    function memoriserOptionsInitiales(listeSelect) {
        if (!listeSelect) {
            return [];
        }

        return Array.prototype.map.call(listeSelect.options, function (option) {
            return {
                value: option.value,
                text: option.textContent,
                recherche: normaliserTexte(option.getAttribute('data-recherche') || option.textContent),
                toujoursVisible: option.value === '' || option.getAttribute('data-toujours-visible') === '1'
            };
        });
    }

    function filtrerOptions(listeSelect, recherche) {
        if (!listeSelect) {
            return;
        }

        if (!Array.isArray(listeSelect._optionsInitiales)) {
            listeSelect._optionsInitiales = memoriserOptionsInitiales(listeSelect);
        }

        var optionsInitiales = listeSelect._optionsInitiales;
        var texteBrut = (recherche && typeof recherche === 'object' && 'value' in recherche)
            ? recherche.value
            : String(recherche || '');
        var terme = normaliserTexte(texteBrut);
        var valeurActuelle = listeSelect.value;
        var correspondances = 0;
        var valeurToujoursPresente = false;

        listeSelect.innerHTML = '';

        optionsInitiales.forEach(function (modele) {
            var correspond = modele.toujoursVisible || terme === '' || modele.recherche.indexOf(terme) !== -1;

            if (!correspond) {
                return;
            }

            if (!modele.toujoursVisible) {
                correspondances++;
            }

            var nouvelleOption = document.createElement('option');
            nouvelleOption.value = modele.value;
            nouvelleOption.textContent = modele.text;

            if (modele.value === valeurActuelle) {
                valeurToujoursPresente = true;
            }

            listeSelect.appendChild(nouvelleOption);
        });

        if (terme !== '' && correspondances === 0) {
            var optionVide = document.createElement('option');
            optionVide.value = '';
            optionVide.disabled = true;
            optionVide.textContent = 'Aucun résultat ne correspond à votre recherche';
            listeSelect.appendChild(optionVide);
        }

        listeSelect.value = valeurToujoursPresente ? valeurActuelle : '';
    }

    if (champDateEvenement && champDateDepart) {
        champDateEvenement.addEventListener('input', synchroniserDateDepart);
        champDateEvenement.addEventListener('change', synchroniserDateDepart);

        var marquerDateDepartPersonnalisee = function () {
            dateDepartModifiee = true;
            if (champDateDepartModifiee) {
                champDateDepartModifiee.value = '1';
            }
        };

        champDateDepart.addEventListener('input', marquerDateDepartPersonnalisee);
        champDateDepart.addEventListener('change', marquerDateDepartPersonnalisee);
    }

    var champRechercheLieu = document.getElementById('recherche_lieu');
    var listeLieux = document.getElementById('lieu_id');
    if (listeLieux) {
        listeLieux._optionsInitiales = memoriserOptionsInitiales(listeLieux);
    }

    if (champRechercheLieu && listeLieux) {
        var appliquerFiltreLieux = function () {
            filtrerOptions(listeLieux, champRechercheLieu.value);
        };
        champRechercheLieu.addEventListener('input', appliquerFiltreLieux);
        champRechercheLieu.addEventListener('search', appliquerFiltreLieux);
    }

    var champRechercheClasse = document.getElementById('recherche_classe');
    var listeClasses = document.getElementById('classe_id');
    if (listeClasses) {
        listeClasses._optionsInitiales = memoriserOptionsInitiales(listeClasses);
    }

    if (champRechercheClasse && listeClasses) {
        var appliquerFiltreClasses = function () {
            filtrerOptions(listeClasses, champRechercheClasse.value);
        };
        champRechercheClasse.addEventListener('input', appliquerFiltreClasses);
        champRechercheClasse.addEventListener('search', appliquerFiltreClasses);
    }

    var champMotif = document.getElementById('motif');
    var groupePrecisionMotif = document.getElementById('groupe-precision-motif');
    var champPrecisionMotif = document.getElementById('precision_motif');

    function mettreAJourAffichagePrecisionMotif() {
        if (!champMotif || !groupePrecisionMotif) {
            return;
        }

        var possedeErreur = groupePrecisionMotif.classList.contains('has-error');
        var possedeValeur = champPrecisionMotif && champPrecisionMotif.value.trim() !== '';
        var afficher = champMotif.value === 'autre' || possedeErreur || possedeValeur;

        groupePrecisionMotif.hidden = !afficher;
    }

    if (champMotif && groupePrecisionMotif) {
        champMotif.addEventListener('change', mettreAJourAffichagePrecisionMotif);
        mettreAJourAffichagePrecisionMotif();
    }

    window.synchroniserDateDepart = synchroniserDateDepart;
    window.filtrerOptions = filtrerOptions;
})();
