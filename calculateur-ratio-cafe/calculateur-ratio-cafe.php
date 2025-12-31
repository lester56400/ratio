<?php
/**
 * Plugin Name: Calculateur de ratio eau/café
 * Plugin URI: https://github.com/raphaellester/calculateur-ratio-cafe
 * Description: Calculateur interactif pour déterminer les ratios café/eau pour différentes méthodes d'extraction.
 * Version: 1.0.0
 * Author: Graine de café
 * Author URI: https://graine-de-cafe.com
 * Text Domain: calculateur-ratio-cafe
 * Domain Path: /languages
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 */

// Si ce fichier est appelé directement, abort
if (!defined('WPINC')) {
    die;
}

// Constante de version pour faciliter la gestion du cache
define('CALCULATEUR_RATIO_CAFE_VERSION', '1.0.0');

/**
 * Fonction de sécurité pour nettoyer les données
 * 
 * @param mixed $data Les données à nettoyer
 * @return mixed Les données nettoyées
 */
function calculateur_ratio_cafe_sanitize_data($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = calculateur_ratio_cafe_sanitize_data($value);
        }
    } else {
        $data = sanitize_text_field($data);
    }
    return $data;
}

/**
 * Enregistre les styles et scripts du calculateur
 */
function calculateur_ratio_cafe_enqueue_assets() {
    // Vérifie si la page courante contient le shortcode
    global $post;
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'calculateur_ratio_cafe')) {
        $plugin_dir_url = plugin_dir_url(__FILE__);
        
        // Enqueue CSS
        wp_enqueue_style(
            'calculateur-ratio-cafe-style',
            $plugin_dir_url . 'assets/calculateur-ratio-cafe.css',
            array(),
            CALCULATEUR_RATIO_CAFE_VERSION,
            'all'
        );
    }
}
add_action('wp_enqueue_scripts', 'calculateur_ratio_cafe_enqueue_assets');

/**
 * Définition du shortcode [calculateur_ratio_cafe]
 */
function calculateur_ratio_cafe_shortcode($atts) {
    // Sécurise les attributs
    $atts = shortcode_atts(
        array(
            'default_method' => 'v60',
            'default_coffee' => '15',
            'default_water' => '240',
        ),
        calculateur_ratio_cafe_sanitize_data($atts),
        'calculateur_ratio_cafe'
    );
    
    ob_start();
    ?>
    <div class="calculateur-ratio-cafe">
        <!-- Style CSS inline pour assurer le chargement et la couleur de fond -->
        <link rel="stylesheet" href="<?php echo plugin_dir_url(__FILE__) . 'assets/calculateur-ratio-cafe.css'; ?>" type="text/css" media="all">
        <style>
            .calculateur-container {
                background-color: #FEEBCB !important;
            }
            .methode-select {
                background-color: #FFF5E5 !important;
            }
            .tips-content {
                background-color: #FFF5E5 !important;
            }
            .input-field {
                background-color: #FFF5E5 !important;
            }
        </style>
        
        <!-- Données structurées pour SEO -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "SoftwareApplication",
            "name": "Calculateur de ratio eau/café",
            "applicationCategory": "LifestyleApplication",
            "operatingSystem": "Web",
            "offers": {
                "@type": "Offer",
                "price": "0",
                "priceCurrency": "EUR"
            },
            "description": "Calculateur interactif pour déterminer les ratios café/eau idéaux pour différentes méthodes d'extraction.",
            "creator": {
                "@type": "Organization",
                "name": "Graine de café"
            },
            "datePublished": "2025-03-14"
        }
        </script>
        
        <div class="calculateur-container">
            <!-- En-tête -->
            <div class="calculateur-header">
                <div class="calculateur-logo">
                    <img src="<?php echo esc_url(plugin_dir_url(__FILE__) . 'assets/logo.svg'); ?>" alt="Logo Café" />
                </div>
                <h2 class="calculateur-title">Calculateur de Ratio Eau/Café</h2>
            </div>
            
            <div class="calculateur-content">
                <div class="calculateur-main">
                    <!-- Sélecteur de méthode -->
                    <div class="calculateur-methode">
                        <label for="calculateur-select-methode" class="methode-label">Méthode d'extraction</label>
                        <select id="calculateur-select-methode" class="methode-select" aria-label="Choisir la méthode d'extraction">
                            <option value="v60" <?php selected($atts['default_method'], 'v60'); ?>>V60/Filtre (1:16)</option>
                            <option value="frenchPress" <?php selected($atts['default_method'], 'frenchPress'); ?>>Cafetière à piston (1:15)</option>
                            <option value="aeropress" <?php selected($atts['default_method'], 'aeropress'); ?>>Aeropress (1:12)</option>
                            <option value="mokaPot" <?php selected($atts['default_method'], 'mokaPot'); ?>>Cafetière italienne (1:7)</option>
                            <option value="expresso" <?php selected($atts['default_method'], 'expresso'); ?>>Expresso (1:2)</option>
                            <option value="ristretto" <?php selected($atts['default_method'], 'ristretto'); ?>>Ristretto (1:1,5)</option>
                            <option value="lungo" <?php selected($atts['default_method'], 'lungo'); ?>>Lungo (1:4)</option>
                            <option value="coldBrew" <?php selected($atts['default_method'], 'coldBrew'); ?>>Cold brew (1:8)</option>
                        </select>
                    </div>
                    
                    <!-- Inputs café et eau -->
                    <div class="calculateur-inputs">
                        <div class="input-group">
                            <label for="calculateur-input-cafe" class="input-label">
                                <span class="input-icon">☕</span> Café (g)
                            </label>
                            <input 
                                type="number" 
                                id="calculateur-input-cafe" 
                                class="input-field" 
                                value="<?php echo esc_attr($atts['default_coffee']); ?>" 
                                min="0" 
                                step="0.1"
                                inputmode="decimal"
                                aria-label="Quantité de café en grammes"
                            />
                        </div>
                        
                        <div class="input-group">
                            <label for="calculateur-input-eau" class="input-label">
                                <span class="input-icon">💧</span> Eau (ml)
                            </label>
                            <input 
                                type="number" 
                                id="calculateur-input-eau" 
                                class="input-field" 
                                value="<?php echo esc_attr($atts['default_water']); ?>" 
                                min="0" 
                                step="1"
                                inputmode="decimal"
                                aria-label="Quantité d'eau en millilitres"
                            />
                        </div>
                    </div>
                    
                    <!-- Conseils de préparation -->
                    <div class="calculateur-tips">
                        <div class="tips-content">
                            <p class="tips-text"></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Explication des ratios avec icône -->
            <div class="ratio-container">
                <div class="ratio-icon">
                    <img src="<?php echo plugin_dir_url(__FILE__) . 'assets/calculator.svg'; ?>" alt="Calculatrice" width="24" height="24">
                </div>
                <p class="ratio-explanation">Les ratios typiques sont: V60/Filtre et French Press (1:16-17 / 60g/L), AeroPress (1:15-17 / 60-67g/L), Cafetière italienne (1:7), Expresso (1:2 / 500g/L), Ristretto (1:1), Lungo (1:3-4) et Cold Brew (1:10 / 100g/L).</p>
            </div>
            
            <!-- Pied de page -->
            <div class="calculateur-footer">
                <p class="footer-text">Pour un café parfaitement équilibré, chaque gramme compte !</p>
            </div>
        </div>
        
        <!-- Script JS inline pour éviter les problèmes de chargement -->
        <script>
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
                    const methodeInitiale = selectMethode.value;
                    mettreAJourConseils(methodeInitiale);
                }
            });
        })();
        </script>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('calculateur_ratio_cafe', 'calculateur_ratio_cafe_shortcode');

/**
 * Fonction d'activation du plugin
 */
function calculateur_ratio_cafe_activation() {
    // Vérifier la compatibilité de la version de WordPress
    if (version_compare(get_bloginfo('version'), '5.0', '<')) {
        deactivate_plugins(plugin_basename(__FILE__));
        wp_die('Ce plugin nécessite WordPress 5.0 ou supérieur.');
    }
}
register_activation_hook(__FILE__, 'calculateur_ratio_cafe_activation');
