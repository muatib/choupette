// resources/js/accessibility.js

class AccessibilityTools {
    constructor() {
        this.settings = this.loadSettings() || {
            fontSize: 'normal', // normal, large, small
            contrast: 'normal', // normal, high
            dyslexiaFont: false // true, false
        };

        // Chargement de la police dyslexique
        this.addDyslexicFontLink();

        // Création de l'interface
        this.createToolbar();

        // Application des paramètres sauvegardés
        this.applySettings();

        // Ajout des écouteurs d'événements
        this.addEventListeners();

        console.log('Accessibilité initialisée avec les paramètres :', this.settings);
    }

    createToolbar() {
        // Créer le bouton de toggle
        const toggleButton = document.createElement('button');
        toggleButton.className = 'accessibility-toggle';
        toggleButton.setAttribute('aria-label', 'Ouvrir les options d\'accessibilité');
        toggleButton.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 8v4"></path>
                <path d="M12 16h.01"></path>
            </svg>
            <span>Accessibilité</span>
        `;

        // Créer le panneau d'accessibilité
        const toolbar = document.createElement('div');
        toolbar.className = 'accessibility-toolbar';
        toolbar.innerHTML = `
            <div class="accessibility-toolbar-header">
                <h3>Options d'accessibilité</h3>
                <button class="accessibility-toolbar-close" aria-label="Fermer le panneau d'accessibilité">&times;</button>
            </div>
            <button id="acc-smaller-text" title="Réduire la taille du texte" aria-label="Réduire la taille du texte">Texte -</button>
            <button id="acc-normal-text" title="Taille de texte normale" aria-label="Taille de texte normale">Normal</button>
            <button id="acc-larger-text" title="Augmenter la taille du texte" aria-label="Augmenter la taille du texte">Texte +</button>
            <button id="acc-contrast" title="Contraste élevé" aria-label="Activer/désactiver le contraste élevé">Contraste</button>
            <button id="acc-dyslexia" title="Police pour dyslexie" aria-label="Activer/désactiver la police pour dyslexie">Dyslexie</button>
            <button id="acc-reset" title="Réinitialiser les paramètres" aria-label="Réinitialiser tous les paramètres">Réinitialiser</button>
        `;

        // Styles de la barre d'outils
        const style = document.createElement('style');
        style.textContent = `
            /* Bouton d'accès au panneau d'accessibilité */
            .accessibility-toggle {
                position: fixed;
                top: 60%;
                right: 0;
                transform: translateY(-50%);
                background-color: #175f66; /* Accent blue */
                color: white;
                border: none;
                border-radius: 8px 0 0 8px;
                padding: 10px;
                cursor: pointer;
                z-index: 9999;
                box-shadow: -2px 0 8px rgba(0,0,0,0.2);
                display: flex;
                flex-direction: column;
                align-items: center;
                transition: all 0.3s ease;
            }

            .accessibility-toggle:hover {
                background-color: #0f4e54;
                padding-right: 15px;
            }

            .accessibility-toggle svg {
                width: 24px;
                height: 24px;
                margin-bottom: 5px;
            }

            .accessibility-toggle span {
                writing-mode: vertical-rl;
                text-orientation: mixed;
                transform: rotate(180deg);
                font-weight: bold;
                font-size: 12px;
                letter-spacing: 1px;
            }

            /* Panneau d'accessibilité */
            .accessibility-toolbar {
                position: fixed;
                top: 60%;
                right: -320px; /* Initialement caché */
                transform: translateY(-50%);
                background-color: #fff;
                border: 1px solid #ddd;
                border-radius: 10px 0 0 10px;
                padding: 15px;
                width: 280px;
                box-shadow: -4px 0 15px rgba(0,0,0,0.15);
                z-index: 9998;
                display: flex;
                flex-direction: column;
                gap: 10px;
                transition: right 0.4s ease;
            }

            .accessibility-toolbar.visible {
                right: 0;
            }

            .accessibility-toolbar-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px solid #eee;
            }

            .accessibility-toolbar-header h3 {
                margin: 0;
                color: #175f66; /* Accent blue */
                font-size: 18px;
            }

            .accessibility-toolbar-close {
                background: none;
                border: none;
                cursor: pointer;
                font-size: 30px;
                color:  #bc9c22;
            }

            .accessibility-toolbar button:not(.accessibility-toolbar-close) {
                padding: 12px;
                cursor: pointer;
                border-radius: 6px;
                border: 1px solid #ddd;
                background: #f9f9f9;
                font-weight: bold;
                transition: all 0.2s ease;
                text-align: center;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            }

            .accessibility-toolbar button:not(.accessibility-toolbar-close):hover {
                background: #eaeaea;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }

            .accessibility-toolbar button.active {
                background: #bc9c22; /* Accent gold */
                color: white;
                border-color: #9e8320;
                box-shadow: 0 2px 8px rgba(188, 156, 34, 0.4);
            }

            body.acc-high-contrast {
                background-color: #000 !important;
                color: #fff !important;
            }

            body.acc-high-contrast a {
                color: #ffff00 !important;
            }

            body.acc-high-contrast button,
            body.acc-high-contrast input,
            body.acc-high-contrast select,
            body.acc-high-contrast textarea {
                background-color: #000 !important;
                color: #fff !important;
                border: 1px solid #fff !important;
            }
        `;

        document.head.appendChild(style);
        document.body.appendChild(toggleButton);
        document.body.appendChild(toolbar);

        // Gérer l'ouverture/fermeture du panneau
        toggleButton.addEventListener('click', () => {
            toolbar.classList.add('visible');
        });

        toolbar.querySelector('.accessibility-toolbar-close').addEventListener('click', () => {
            toolbar.classList.remove('visible');
        });

        // Mettre à jour l'état actif des boutons
        this.updateButtonStates();
    }

    addDyslexicFontLink() {
        // Vérifier si la police n'est pas déjà chargée
        if (!document.getElementById('dyslexic-font-style')) {
            const styleElement = document.createElement('style');
            styleElement.id = 'dyslexic-font-style';
            styleElement.textContent = `
                @font-face {
                    font-family: 'OpenDyslexic';
                    src: url('https://cdn.jsdelivr.net/npm/open-dyslexic@1.0.3/open-dyslexic-regular.woff') format('woff');
                    font-weight: normal;
                    font-style: normal;
                    font-display: swap;
                }

                body.acc-dyslexia-font,
                body.acc-dyslexia-font * {
                    font-family: 'OpenDyslexic', Arial, sans-serif !important;
                    letter-spacing: 0.05em !important;
                    word-spacing: 0.15em !important;
                    line-height: 1.5 !important;
                    font-weight: normal !important;
                }
            `;
            document.head.appendChild(styleElement);
        }
    }

    addEventListeners() {
        document.getElementById('acc-smaller-text').addEventListener('click', () => {
            this.setFontSize('small');
            this.updateButtonStates();
        });

        document.getElementById('acc-normal-text').addEventListener('click', () => {
            this.setFontSize('normal');
            this.updateButtonStates();
        });

        document.getElementById('acc-larger-text').addEventListener('click', () => {
            this.setFontSize('large');
            this.updateButtonStates();
        });

        document.getElementById('acc-contrast').addEventListener('click', () => {
            this.toggleContrast();
            this.updateButtonStates();
        });

        document.getElementById('acc-dyslexia').addEventListener('click', () => {
            this.toggleDyslexiaFont();
            this.updateButtonStates();
        });

        document.getElementById('acc-reset').addEventListener('click', () => {
            this.resetSettings();
            this.updateButtonStates();
        });
    }

    updateButtonStates() {
        // Réinitialiser tous les boutons
        document.querySelectorAll('.accessibility-toolbar button').forEach(button => {
            button.classList.remove('active');
        });

        // Mettre à jour l'état des boutons selon les paramètres actuels
        if (this.settings.fontSize === 'small') {
            document.getElementById('acc-smaller-text').classList.add('active');
        } else if (this.settings.fontSize === 'large') {
            document.getElementById('acc-larger-text').classList.add('active');
        } else {
            document.getElementById('acc-normal-text').classList.add('active');
        }

        if (this.settings.contrast === 'high') {
            document.getElementById('acc-contrast').classList.add('active');
        }

        if (this.settings.dyslexiaFont) {
            document.getElementById('acc-dyslexia').classList.add('active');
        }
    }

    setFontSize(size) {
        // Mémoriser l'état précédent
        const prevSize = this.settings.fontSize;

        // Mettre à jour les paramètres
        this.settings.fontSize = size;

        // Appliquer la nouvelle taille
        this.applyFontSize();

        // Sauvegarder les paramètres
        this.saveSettings();

        console.log(`Taille de police changée de ${prevSize} à ${size}`);
    }

    applyFontSize() {
        // Utiliser CSS variables pour une meilleure compatibilité
        let sizePercentage = '100%';

        switch (this.settings.fontSize) {
            case 'small':
                sizePercentage = '85%';
                break;
            case 'large':
                sizePercentage = '135%';
                break;
            default:
                sizePercentage = '100%';
        }

        // Appliquer directement au niveau HTML pour affecter tout le document
        document.documentElement.style.setProperty('--acc-font-size', sizePercentage);
        document.documentElement.style.fontSize = 'var(--acc-font-size)';
    }

    toggleContrast() {
        // Inverser l'état du contraste
        this.settings.contrast = this.settings.contrast === 'high' ? 'normal' : 'high';

        // Appliquer le contraste
        if (this.settings.contrast === 'high') {
            document.body.classList.add('acc-high-contrast');
        } else {
            document.body.classList.remove('acc-high-contrast');
        }

        // Sauvegarder les paramètres
        this.saveSettings();

        console.log(`Contraste changé à: ${this.settings.contrast}`);
    }

    toggleDyslexiaFont() {
        // Inverser l'état de la police dyslexique
        this.settings.dyslexiaFont = !this.settings.dyslexiaFont;

        // Appliquer la police
        if (this.settings.dyslexiaFont) {
            document.body.classList.add('acc-dyslexia-font');
        } else {
            document.body.classList.remove('acc-dyslexia-font');
        }

        // Sauvegarder les paramètres
        this.saveSettings();

        console.log(`Police dyslexique: ${this.settings.dyslexiaFont ? 'activée' : 'désactivée'}`);
    }

    applySettings() {
        // Appliquer la taille de police
        this.applyFontSize();

        // Appliquer le contraste
        if (this.settings.contrast === 'high') {
            document.body.classList.add('acc-high-contrast');
        } else {
            document.body.classList.remove('acc-high-contrast');
        }

        // Appliquer la police dyslexique
        if (this.settings.dyslexiaFont) {
            document.body.classList.add('acc-dyslexia-font');
        } else {
            document.body.classList.remove('acc-dyslexia-font');
        }
    }

    resetSettings() {
        // Réinitialiser les paramètres
        this.settings = {
            fontSize: 'normal',
            contrast: 'normal',
            dyslexiaFont: false
        };

        // Supprimer les classes d'accessibilité
        document.body.classList.remove('acc-high-contrast', 'acc-dyslexia-font');

        // Réinitialiser la taille de police
        document.documentElement.style.setProperty('--acc-font-size', '100%');
        document.documentElement.style.fontSize = 'var(--acc-font-size)';

        // Sauvegarder les paramètres
        this.saveSettings();

        console.log('Paramètres réinitialisés');
    }

    saveSettings() {
        localStorage.setItem('accessibilitySettings', JSON.stringify(this.settings));
    }

    loadSettings() {
        const savedSettings = localStorage.getItem('accessibilitySettings');
        return savedSettings ? JSON.parse(savedSettings) : null;
    }
}

// Initialiser les outils d'accessibilité une fois que tout est chargé
function initAccessibility() {
    window.accessibilityTools = new AccessibilityTools();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAccessibility);
} else {
    initAccessibility();
}

export default AccessibilityTools;
