document.addEventListener('DOMContentLoaded', function() {
    const relayPointsContainer = document.getElementById('relay-points-container');
    const searchButton = document.getElementById('search-relay-points');
    const postalCodeInput = document.getElementById('relay-search-code');
    const relayPointsList = document.getElementById('relay-points-list');
    const relayPointIdInput = document.getElementById('relay_point_id');

    if (!searchButton || !postalCodeInput || !relayPointsList) {
        return; // Sortir si les éléments nécessaires n'existent pas
    }

    // Fonction pour rechercher les points relais
    function searchRelayPoints() {
        const postalCode = postalCodeInput.value.trim();

        // Validation basique du code postal
        if (!postalCode || !/^\d{5}$/.test(postalCode)) {
            showError(postalCodeInput, 'Veuillez saisir un code postal valide (5 chiffres)');
            return;
        }

        // Afficher l'indicateur de chargement
        relayPointsList.innerHTML = '<div class="loading">Recherche des points relais...</div>';

        // Effectuer la requête AJAX
        fetch(`/shipping/relay-points/search?postal_code=${postalCode}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur lors de la recherche des points relais');
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.points && data.points.length > 0) {
                    displayRelayPoints(data.points);
                } else {
                    relayPointsList.innerHTML = '<div class="no-results">Aucun point relais trouvé pour ce code postal.</div>';
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                relayPointsList.innerHTML = `<div class="error">Une erreur est survenue: ${error.message}</div>`;
            });
    }

    // Fonction pour afficher les points relais
    function displayRelayPoints(points) {
        // Trier les points par distance
        points.sort((a, b) => parseFloat(a.distance) - parseFloat(b.distance));

        let html = '<ul class="relay-points">';

        points.forEach(point => {
            html += `
                <li class="relay-point">
                    <input type="radio" name="relay_point" id="relay_${point.id}" value="${point.id}">
                    <label for="relay_${point.id}">
                        <div class="relay-info">
                            <strong>${point.name}</strong>
                            <address>
                                ${point.address}<br>
                                ${point.additional_address ? point.additional_address + '<br>' : ''}
                                ${point.postal_code} ${point.city}
                            </address>
                            <p class="distance">${point.distance} km</p>
                        </div>
                    </label>
                </li>
            `;
        });

        html += '</ul>';
        relayPointsList.innerHTML = html;

        // Ajouter des événements pour les radios
        document.querySelectorAll('input[name="relay_point"]').forEach(radio => {
            radio.addEventListener('change', function() {
                relayPointIdInput.value = this.value;

                // Mettre en évidence le point sélectionné
                document.querySelectorAll('.relay-point').forEach(point => {
                    point.classList.remove('selected');
                });
                this.closest('.relay-point').classList.add('selected');
            });
        });
    }

    // Fonction pour afficher les erreurs
    function showError(element, message) {
        const container = element.parentElement;
        let errorDiv = container.querySelector('.error-message');

        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            container.appendChild(errorDiv);
        }

        errorDiv.textContent = message;
        element.classList.add('error');

        // Supprimer l'erreur lors de la saisie
        element.addEventListener('input', function() {
            this.classList.remove('error');
            errorDiv.textContent = '';
        }, { once: true });
    }

    // Écouteur d'événements pour le bouton de recherche
    searchButton.addEventListener('click', searchRelayPoints);

    // Écouteur d'événements pour la touche Entrée
    postalCodeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchRelayPoints();
        }
    });
});
