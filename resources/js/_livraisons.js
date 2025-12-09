document.addEventListener('DOMContentLoaded', function() {
    const shippingInputs = document.querySelectorAll('input[name="shipping_method"]');
    const shippingCostElement = document.querySelector('.js-shipping-cost');
    const totalElement = document.querySelector('.js-total');
    const relayPointsContainer = document.getElementById('relay-points-container');
    const searchRelayButton = document.getElementById('search-relay-points');
    const relayPointsList = document.getElementById('relay-points-list');
    const relayPointIdInput = document.getElementById('relay_point_id');
    const relaySearchCode = document.getElementById('relay-search-code');

    // Récupérer le sous-total depuis un attribut data sur un élément HTML
    const subtotalElement = document.querySelector('[data-subtotal]');
    const subtotal = subtotalElement ? parseFloat(subtotalElement.dataset.subtotal) : 0;

    /**
     * Format a price in euros with two decimal places and a comma separator.
     * @param {number} price - The price to format.
     * @return {string} The formatted price.
     */
    function formatPrice(price) {
        return price.toFixed(2).replace('.', ',') + ' €';
    }

    /**
     * Update the shipping cost and total price based on the selected shipping method.
     * @param {string} method - The selected shipping method.
     */
    function updateTotals(method) {
        let shippingCost = 0;

        switch(method) {
            case 'colissimo':
                shippingCost = 5.95;
                break;
            case 'chronopost':
                shippingCost = 14.90;
                break;
            case 'mondial_relay':
                shippingCost = 4.50;
                break;
        }

        const total = subtotal + shippingCost;

        shippingCostElement.textContent = formatPrice(shippingCost);
        totalElement.textContent = formatPrice(total);
    }

    // Afficher/masquer le conteneur des points relais selon la méthode sélectionnée
    function toggleRelayPointsContainer(method) {
        if (method === 'mondial_relay') {
            relayPointsContainer.style.display = 'block';
        } else {
            relayPointsContainer.style.display = 'none';
            // Réinitialiser la sélection du point relais
            if (relayPointIdInput) relayPointIdInput.value = '';
        }
    }

    // Update the totals when the user selects a shipping method
    shippingInputs.forEach(input => {
        input.addEventListener('change', function() {
            updateTotals(this.value);
            toggleRelayPointsContainer(this.value);
        });
    });

    // Initialiser les totaux avec la méthode par défaut
    const defaultMethod = document.querySelector('input[name="shipping_method"]:checked');
    if (defaultMethod) {
        updateTotals(defaultMethod.value);
        toggleRelayPointsContainer(defaultMethod.value);
    }

    // Recherche des points relais (simulation - à remplacer par votre API)
    if (searchRelayButton) {
        searchRelayButton.addEventListener('click', function() {
            const postalCode = relaySearchCode.value.trim();

            if (!postalCode) {
                alert('Veuillez saisir un code postal valide');
                return;
            }

            // Simuler le chargement
            relayPointsList.innerHTML = '<p>Recherche des points relais...</p>';

            // Ici, vous devriez faire un appel API à Mondial Relay
            // Simulation pour l'exemple
            setTimeout(() => {
                const mockPoints = [
                    { id: 'PR001', name: 'Tabac de la Gare', address: '12 rue de la Gare', postal_code: postalCode, city: 'Ville Example' },
                    { id: 'PR002', name: 'Supermarché Express', address: '45 avenue Principale', postal_code: postalCode, city: 'Ville Example' },
                    { id: 'PR003', name: 'Librairie du Centre', address: '8 place du Marché', postal_code: postalCode, city: 'Ville Example' }
                ];

                // Afficher les points relais
                displayRelayPoints(mockPoints);
            }, 1000);
        });
    }

    /**
     * Affiche les points relais dans la liste
     * @param {Array} points - Liste des points relais
     */
    function displayRelayPoints(points) {
        if (!points || points.length === 0) {
            relayPointsList.innerHTML = '<p>Aucun point relais trouvé pour ce code postal.</p>';
            return;
        }

        let html = '<ul class="relay-points">';

        points.forEach(point => {
            html += `
                <li class="relay-point">
                    <input type="radio" name="relay_point" id="relay_${point.id}" value="${point.id}">
                    <label for="relay_${point.id}">
                        <strong>${point.name}</strong><br>
                        ${point.address}<br>
                        ${point.postal_code} ${point.city}
                    </label>
                </li>
            `;
        });

        html += '</ul>';
        relayPointsList.innerHTML = html;

        // Ajouter des événements sur les radios des points relais
        document.querySelectorAll('input[name="relay_point"]').forEach(radio => {
            radio.addEventListener('change', function() {
                relayPointIdInput.value = this.value;
            });
        });
    }
});
