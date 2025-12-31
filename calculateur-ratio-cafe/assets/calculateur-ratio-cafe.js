/**
 * Calculateur de ratio eau/café
 * Script JS pour gérer les calculs de ratios eau/café
 * Version vanilla JS (sans jQuery)
 */

(function() {
    'use strict';

    // Données des méthodes d'extraction et conseils
    const METHODES_PREPARATION = {
        frenchPress: { 
            ratio: 1/16.7, // 60g/L
            tips: 'Mouture grossière, temps d\'infusion de 4 minutes. Ajustable entre 55-70g/L selon l\'intensité désirée.' 
        },
        v60: { 
            ratio: 1/16.7, // 60g/L
            tips: 'Mouture moyenne-fine, temps d\'infusion de 3 à 3 min 30. Ajustable entre 55-70g/L selon l\'intensité.' 
        },
        aeropress: { 
            ratio: 1/16, // 60-67g/L
            tips: 'Mouture moyenne, temps d\'infusion de 1 min 30 à 2 minutes. Large plage possible (50-85g/L).' 
        },
        mokaPot: { 
            ratio: 1/7, 
            tips: 'Mouture fine, feu doux, éviter de trop tasser le café.' 
        },
        expresso: { 
            ratio: 1/2, // 500g/L
            tips: 'Mouture très fine, extraction de 25-30 secondes, 9 bars de pression recommandés.' 
        },
        ristretto: { 
            ratio: 1/1, // Plus concentré que l'expresso standard
            tips: 'Mouture très fine, extraction courte de 15-20 secondes, même dose mais moins d\'eau que l\'expresso.' 
        },
        lungo: { 
            ratio: 1/3.5, // Moyenne entre 1:3 et 1:4
            tips: 'Mouture fine, extraction prolongée de 35-40 secondes, même dose mais plus d\'eau que l\'expresso.' 
        },
        coldBrew: { 
            ratio: 1/10, // 100g/L (moyenne du concentré standard)
            tips: 'Mouture grossière, temps d\'infusion de 12-24 heures (idéal 14h). Diluer selon préférence.' 
        }
    };

    // Initialisation du calculateur quand le DOM est prêt
    document.addEventListener('DOMContentLoaded', function() {
        // Récupérer les éléments du DOM
        const selectMethode = document.getElementById('calculateur-select-methode');
        const inputCafe = document.getElementById('calculateur-input-cafe');
        const inputEau = document.getElementById('calculateur-input-eau');
        const tipsElement = document.querySelector('.tips-text');
        
        // Variable pour suivre le dernier champ modifié
        let dernierChampModifie = 'cafe';
        
        /**
         * Calculer la conversion selon le ratio
         */
        function calculerConversion(type, valeur, ratio) {
            const nombre = parseFloat(valeur) || 0;
            
            if (type === 'cafe' && nombre > 0) {
                return Math.round((nombre / ratio) * 10) / 10;
            } else if (type === 'eau' && nombre > 0) {
                return Math.round((nombre * ratio) * 10) / 10;
            }
            
            return 0;
        }
        
        /**
         * Mettre à jour les conseils selon la méthode sélectionnée
         */
        function mettreAJourConseils(methode) {
            // Vérifier si la méthode existe avant d'y accéder
            if (methode && METHODES_PREPARATION[methode]) {
                const conseils = METHODES_PREPARATION[methode].tips;
                tipsElement.textContent = conseils;
            } else {
                console.warn('Méthode non reconnue:', methode);
                // Utiliser une méthode par défaut si celle spécifiée n'existe pas
                tipsElement.textContent = METHODES_PREPARATION['v60'].tips;
            }
        }
        
        /**
         * Gérer le changement de méthode
         */
        if (selectMethode) {
            selectMethode.addEventListener('change', function() {
                const methodeSelectionnee = this.value;
                
                // Vérifier si la méthode sélectionnée existe dans notre objet
                if (!METHODES_PREPARATION[methodeSelectionnee]) {
                    console.warn('Méthode invalide sélectionnée:', methodeSelectionnee);
                    return; // Sortir de la fonction si la méthode n'existe pas
                }
                
                const ratioSelectionne = METHODES_PREPARATION[methodeSelectionnee].ratio;
                
                // Mettre à jour les conseils
                mettreAJourConseils(methodeSelectionnee);
                
                // Recalculer selon le dernier champ modifié
                if (dernierChampModifie === 'cafe') {
                    const valeurCafe = inputCafe.value;
                    const nouvelleEau = calculerConversion('cafe', valeurCafe, ratioSelectionne);
                    inputEau.value = nouvelleEau;
                } else {
                    const valeurEau = inputEau.value;
                    const nouveauCafe = calculerConversion('eau', valeurEau, ratioSelectionne);
                    inputCafe.value = nouveauCafe;
                }
            });
        }
        
        /**
         * Gérer le changement de quantité de café
         */
        if (inputCafe) {
            inputCafe.addEventListener('input', function() {
                dernierChampModifie = 'cafe';
                const valeurCafe = this.value;
                const methodeSelectionnee = selectMethode.value;
                const ratioSelectionne = METHODES_PREPARATION[methodeSelectionnee].ratio;
                
                const nouvelleEau = calculerConversion('cafe', valeurCafe, ratioSelectionne);
                inputEau.value = nouvelleEau;
            });
        }
        
        /**
         * Gérer le changement de quantité d'eau
         */
        if (inputEau) {
            inputEau.addEventListener('input', function() {
                dernierChampModifie = 'eau';
                const valeurEau = this.value;
                const methodeSelectionnee = selectMethode.value;
                const ratioSelectionne = METHODES_PREPARATION[methodeSelectionnee].ratio;
                
                const nouveauCafe = calculerConversion('eau', valeurEau, ratioSelectionne);
                inputCafe.value = nouveauCafe;
            });
        }
        
        // Initialiser les conseils au chargement
        if (selectMethode && tipsElement) {
            mettreAJourConseils('v60');
        }
    });

})();
