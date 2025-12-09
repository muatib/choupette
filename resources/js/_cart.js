/**
 * Gestion du panier
 */

document.addEventListener('DOMContentLoaded', function() {
    // Gestion du hover sur le panier
    const cartIcon = document.querySelector('.cart-icon');
    if (cartIcon) {
        cartIcon.addEventListener('mouseenter', function() {
            /**
             * Récupère le contenu du panier et le met à jour
             */
            fetch('/panier/content')
            .then(response => response.json())
            .then(data => {
                const cartItems = document.querySelector('.cart-items');
                const cartTotal = document.querySelector('.cart-total');

                if (cartItems) {
                    if (data.cartContent && data.cartContent.length > 0) {
                        cartItems.innerHTML = data.cartContent.map(item => `
                            <div class="dropdown-item">
                                <span class="item-name">${item.name}</span>
                                <span class="item-details">
                                    ${item.quantity} x ${item.price.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace('.', ',')} €
                                    = ${(item.price * item.quantity).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace('.', ',')} €
                                </span>
                            </div>
                        `).join('');
                    } else {
                        cartItems.innerHTML = '<div class="cart-empty">Votre panier est vide</div>';
                    }
                }

                if (cartTotal && typeof data.total !== 'undefined') {
                    cartTotal.textContent = `Total: ${data.total.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace('.', ',')} €`;
                }
            });
        });
    }

    // Ajouter au panier
    const addToCartButtons = document.querySelectorAll('.btn-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            /**
             * Ajoute un produit au panier
             * @param {number} productId Identifiant du produit
             */
            const productId = this.dataset.productId;

            fetch('/panier/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    updateCartContent(data);
                    showNotification('Produit ajouté au panier');
                }
            });
        });
    });

    // Mettre à jour la quantité
    const quantityButtons = document.querySelectorAll('.quantity-btn');
    quantityButtons.forEach(button => {
        button.addEventListener('click', function() {
            /**
             * Met à jour la quantité d'un produit dans le panier
             * @param {number} productId Identifiant du produit
             * @param {number} quantity Nouvelle quantité
             */
            const input = this.parentElement.querySelector('input');
            const productId = input.dataset.productId;
            let quantity = parseInt(input.value);

            if(this.classList.contains('plus')) {
                quantity++;
            } else if(this.classList.contains('minus') && quantity > 1) {
                quantity--;
            }

            updateCartItem(productId, quantity);
        });
    });

    // Supprimer un produit du panier
    document.querySelectorAll('.delete-item').forEach(button => {
        button.addEventListener('click', function() {
            /**
             * Supprime un produit du panier
             * @param {number} productId Identifiant du produit
             * @param {string} modelName Nom du modèle
             */
            const productId = this.dataset.productId;
            const modelName = this.dataset.model;

            fetch('/panier/remove', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    product_id: productId,
                    model_name: modelName
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    window.location.reload();
                }
            });
        });
    });

    // Vider le panier
    const emptyCartButton = document.querySelector('.empty-cart');
    if(emptyCartButton) {
        emptyCartButton.addEventListener('click', clearCart);
    }
});

/**
 * Met à jour le contenu du panier
 * @param {object} data Données du panier
 */
function updateCartContent(data) {
    // Mise à jour du compteur
    const cartCounts = document.querySelectorAll('.cart-count');
    cartCounts.forEach(element => {
        element.textContent = data.cartCount;
    });

    // Mise à jour du contenu du dropdown
    const cartItems = document.querySelector('.cart-items');
    const cartTotal = document.querySelector('.cart-total');

    if (cartItems && data.cartContent) {
        if (data.cartContent.length > 0) {
            cartItems.innerHTML = data.cartContent.map(item => `
                <div class="dropdown-item">
                    <span class="item-name">${item.name}</span>
                    <span class="item-details">
                        ${item.quantity} x ${item.price.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace('.', ',')} €
                        = ${(item.price * item.quantity).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace('.', ',')} €
                    </span>
                </div>
            `).join('');
        } else {
            cartItems.innerHTML = '<div class="cart-empty">Votre panier est vide</div>';
        }
    }

    if (cartTotal) {
        cartTotal.textContent = `Total: ${data.total.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).replace('.', ',')} €`;
    }
}

/**
 * Met à jour la quantité d'un produit dans le panier
 * @param {number} productId Identifiant du produit
 * @param {number} quantity Nouvelle quantité
 */
function updateCartItem(productId, quantity) {
    fetch('/panier/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            window.location.reload();
        }
    });
}

/**
 * Vide le panier
 */
function clearCart() {
    fetch('/panier/clear', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            window.location.reload();
        }
    });
}

/**
 * Affiche une notification
 * @param {string} message Message à afficher
 */
function showNotification(message) {
    // Créer ou réutiliser un élément de notification
    let notification = document.querySelector('.cart-notification');
    if (!notification) {
        notification = document.createElement('div');
        notification.className = 'cart-notification';
        document.body.appendChild(notification);
    }

    notification.textContent = message;
    notification.classList.add('show');

    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

/**
 * Met à jour l'image principale
 * @param {string} src URL de l'image
 */
function updateMainImage(src) {
    const mainImage = document.getElementById('main-product-image');
    const thumbnails = document.querySelectorAll('.gallery-thumbnail');

    mainImage.src = src;

    // Mise à jour de la classe active
    thumbnails.forEach(thumb => {
        thumb.classList.remove('active');
        if (thumb.src === src) {
            thumb.classList.add('active');
        }
    });
}

