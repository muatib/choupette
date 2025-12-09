// shop.js
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des menus déroulants de la boutique
    const mainCategories = document.querySelector('.main-categories');
    if (mainCategories) {
        const faitsMainBlock = document.getElementById('faits-main-block');
        const accessoiresBlock = document.getElementById('accessoires-block');
        const faitsMainDropdown = document.getElementById('faits-main-dropdown');
        const accessoiresDropdown = document.getElementById('accessoires-dropdown');
        const faitsMainToggleIcon = faitsMainBlock.querySelector('.toggle-icon');
        const accessoiresToggleIcon = accessoiresBlock.querySelector('.toggle-icon');

        // Fermer tous les menus par défaut
        faitsMainDropdown.classList.remove('open');
        accessoiresDropdown.classList.remove('open');
        faitsMainToggleIcon.classList.remove('open');
        accessoiresToggleIcon.classList.remove('open');

        // Fonction pour fermer tous les menus
        function closeAllDropdowns() {
            faitsMainDropdown.classList.remove('open');
            accessoiresDropdown.classList.remove('open');
            faitsMainToggleIcon.classList.remove('open');
            accessoiresToggleIcon.classList.remove('open');
        }

        // Gestionnaire de clic pour le bloc "Faits Main"
        faitsMainBlock.addEventListener('click', function(e) {
            // Ne rien faire si on clique sur un lien
            if (e.target.tagName === 'A') {
                return;
            }

            // Si on clique sur le titre ou la flèche
            if (e.target === this || e.target.classList.contains('main-category-title') || e.target.classList.contains('toggle-icon')) {
                // Fermer l'autre menu
                accessoiresDropdown.classList.remove('open');
                accessoiresToggleIcon.classList.remove('open');

                // Basculer l'état du menu courant
                faitsMainDropdown.classList.toggle('open');
                faitsMainToggleIcon.classList.toggle('open');

                e.stopPropagation();
            }
        });

        // Gestionnaire de clic pour le bloc "Accessoires"
        accessoiresBlock.addEventListener('click', function(e) {
            // Ne rien faire si on clique sur un lien
            if (e.target.tagName === 'A') {
                return;
            }

            // Si on clique sur le titre ou la flèche
            if (e.target === this || e.target.classList.contains('main-category-title') || e.target.classList.contains('toggle-icon')) {
                // Fermer l'autre menu
                faitsMainDropdown.classList.remove('open');
                faitsMainToggleIcon.classList.remove('open');

                // Basculer l'état du menu courant
                accessoiresDropdown.classList.toggle('open');
                accessoiresToggleIcon.classList.toggle('open');

                e.stopPropagation();
            }
        });

        // Fermer les menus lorsqu'on clique sur un lien de catégorie
        const categoryLinks = document.querySelectorAll('.category-link');
        categoryLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeAllDropdowns();
            });
        });

        // Fermer les menus si on clique ailleurs sur la page
        document.addEventListener('click', function(e) {
            if (!faitsMainBlock.contains(e.target) && !accessoiresBlock.contains(e.target)) {
                closeAllDropdowns();
            }
        });
    }

    // Fonction pour mettre à jour l'image principale
    window.updateMainImage = function(src, modelName, element) {
        const mainImage = document.getElementById('main-product-image');
        if (!mainImage) return; // Vérifie si l'élément existe

        const thumbnails = document.querySelectorAll('.gallery-thumbnail');
        const items = document.querySelectorAll('.gallery-item');

        mainImage.src = src;

        // Mise à jour de la classe active
        thumbnails.forEach(thumb => thumb.classList.remove('active'));
        items.forEach(item => item.classList.remove('selected'));

        element.classList.add('active');
        element.parentElement.classList.add('selected');

        // Mise à jour du modèle sélectionné pour le panier
        const selectedModel = document.getElementById('selected-model');
        if (selectedModel) {
            selectedModel.value = modelName;
        }
    };

    // Zoom sur l'image principale - seulement si l'élément existe
    const mainProductImage = document.getElementById('main-product-image');
    if (mainProductImage) {
        mainProductImage.addEventListener('click', function() {
            const imgSrc = this.src;
            const modal = document.createElement('div');
            modal.style.cssText = `
               position: fixed;
               top: 0;
               left: 0;
               width: 100%;
               height: 100%;
               background: rgba(0,0,0,0.9);
               display: flex;
               justify-content: center;
               align-items: center;
               z-index: 1000;
               cursor: pointer;
            `;

            const img = document.createElement('img');
            img.src = imgSrc;
            img.style.cssText = `
               max-width: 90%;
               max-height: 90vh;
               object-fit: contain;
            `;

            modal.appendChild(img);
            document.body.appendChild(modal);

            modal.onclick = function() {
                document.body.removeChild(modal);
            };
        });
    }
});
