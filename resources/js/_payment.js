document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const cardForm = document.getElementById('card-form');
    const paypalForm = document.getElementById('paypal-form');
    const bankTransferForm = document.getElementById('bank-transfer-form');

    // Gestion de l'affichage des formulaires selon la méthode choisie
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            cardForm.style.display = 'none';
            paypalForm.style.display = 'none';
            bankTransferForm.style.display = 'none';

            switch(this.value) {
                case 'card':
                    cardForm.style.display = 'block';
                    break;
                case 'paypal':
                    paypalForm.style.display = 'block';
                    break;
                case 'bank-transfer':
                    bankTransferForm.style.display = 'block';
                    break;
            }
        });
    });

    // Initialisation de Stripe si l'élément existe
    if (document.getElementById('card-element')) {
        // Récupérer la clé publique Stripe depuis une balise meta
        const stripeKey = document.querySelector('meta[name="stripe-key"]').getAttribute('content');
        const stripe = Stripe(stripeKey);
        const elements = stripe.elements();

        // Création de l'élément de carte
        const cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    '::placeholder': {
                        color: '#aab7c4'
                    }
                },
                invalid: {
                    color: '#fa755a',
                    iconColor: '#fa755a'
                }
            }
        });

        // Montage de l'élément de carte dans le DOM
        cardElement.mount('#card-element');

        // Gestion des erreurs de saisie
        cardElement.addEventListener('change', function(event) {
            var displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });

        // Gestion du formulaire avec Stripe
        const form = document.getElementById('payment-form');
        const cardButton = document.getElementById('card-button');

        if (form && cardButton) {
            const clientSecret = cardButton.dataset.secret;

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const cardHolderName = document.getElementById('card_name').value;

                // Vérifier que le nom est renseigné
                if (cardHolderName.trim() === '') {
                    showError(document.getElementById('card_name'), 'Nom requis');
                    return;
                }

                // Désactiver le bouton pendant le traitement
                cardButton.disabled = true;
                cardButton.textContent = 'Traitement en cours...';

                try {
                    // Confirmation du paiement avec Stripe
                    const result = await stripe.confirmCardPayment(clientSecret, {
                        payment_method: {
                            card: cardElement,
                            billing_details: { name: cardHolderName }
                        }
                    });

                    if (result.error) {
                        // Afficher l'erreur
                        const errorElement = document.getElementById('card-errors');
                        errorElement.textContent = result.error.message;

                        // Réactiver le bouton
                        cardButton.disabled = false;
                        cardButton.textContent = 'Payer';
                    } else {
                        if (result.paymentIntent.status === 'succeeded') {
                            // Le paiement a réussi, soumettre le formulaire avec les IDs
                            document.getElementById('payment_intent_id').value = result.paymentIntent.id;
                            document.getElementById('payment_method_id').value = result.paymentIntent.payment_method;

                            // Log pour débogage
                            console.log('Paiement réussi, ID:', result.paymentIntent.id);
                            console.log('Payment method ID:', result.paymentIntent.payment_method);

                            // Soumettre le formulaire
                            form.submit();
                        } else if (result.paymentIntent.status === 'requires_action') {
                            // 3D Secure est requis, gérer la redirection vers la page 3DS
                            const { error, paymentIntent } = await stripe.handleCardAction(clientSecret);

                            if (error) {
                                // Afficher l'erreur
                                const errorElement = document.getElementById('card-errors');
                                errorElement.textContent = error.message;

                                // Réactiver le bouton
                                cardButton.disabled = false;
                                cardButton.textContent = 'Payer';
                            } else if (paymentIntent.status === 'succeeded') {
                                // Le 3DS a réussi, soumettre le formulaire
                                document.getElementById('payment_intent_id').value = paymentIntent.id;
                                document.getElementById('payment_method_id').value = paymentIntent.payment_method;
                                form.submit();
                            } else {
                                // Autre statut après 3DS
                                const errorElement = document.getElementById('card-errors');
                                errorElement.textContent = 'Paiement non complété. Statut: ' + paymentIntent.status;

                                // Réactiver le bouton
                                cardButton.disabled = false;
                                cardButton.textContent = 'Payer';
                            }
                        } else {
                            // Autre statut
                            const errorElement = document.getElementById('card-errors');
                            errorElement.textContent = 'Statut du paiement: ' + result.paymentIntent.status;

                            // Réactiver le bouton
                            cardButton.disabled = false;
                            cardButton.textContent = 'Payer';
                        }
                    }
                } catch (err) {
                    console.error('Erreur lors du traitement:', err);
                    const errorElement = document.getElementById('card-errors');
                    errorElement.textContent = 'Une erreur est survenue: ' + err.message;

                    // Réactiver le bouton
                    cardButton.disabled = false;
                    cardButton.textContent = 'Payer';
                }
            });
        }
    } else {
        // Conserver la gestion traditionnelle du formulaire de carte pour la rétrocompatibilité
        const form = document.getElementById('payment-form');
        if (form) {
            const cardNumber = document.getElementById('card_number');
            const expiry = document.getElementById('expiry');
            const cvv = document.getElementById('cvv');
            const cardName = document.getElementById('card_name');

            // Ne pas exécuter ces gestionnaires si ces éléments n'existent plus
            if (cardNumber) {
                // Formatage du numéro de carte
                cardNumber.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
                    if (value.length > 16) value = value.substr(0, 16);
                    value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
                    e.target.value = value;
                });
            }

            if (expiry) {
                // Formatage de la date d'expiration
                expiry.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 4) value = value.substr(0, 4);
                    if (value.length > 2) value = value.substr(0, 2) + '/' + value.substr(2);
                    e.target.value = value;
                });
            }

            if (cvv) {
                // Formatage du CVV
                cvv.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    e.target.value = value.substr(0, 4);
                });
            }

            if (cardName) {
                // Formatage du nom
                cardName.addEventListener('input', function(e) {
                    e.target.value = e.target.value.toUpperCase();
                });
            }

            // Validation avant soumission (ancienne méthode)
            form.addEventListener('submit', function(e) {
                // Vérifier si nous sommes dans le formulaire de carte traditionnel
                if (form.querySelector('input[name="payment_method"]')?.value === 'card' &&
                    document.getElementById('card_number')) {
                    e.preventDefault();

                    // Validation basique
                    let isValid = true;

                    // Vérification du numéro de carte
                    if (cardNumber.value.replace(/\s/g, '').length !== 16) {
                        showError(cardNumber, 'Numéro de carte invalide');
                        isValid = false;
                    }

                    // Vérification de la date d'expiration
                    if (!/^\d{2}\/\d{2}$/.test(expiry.value)) {
                        showError(expiry, 'Date d\'expiration invalide');
                        isValid = false;
                    }

                    // Vérification du CVV
                    if (!/^\d{3,4}$/.test(cvv.value)) {
                        showError(cvv, 'CVV invalide');
                        isValid = false;
                    }

                    // Vérification du nom
                    if (cardName.value.trim() === '') {
                        showError(cardName, 'Nom requis');
                        isValid = false;
                    }

                    if (isValid) {
                        form.submit();
                    }
                }
            });
        }
    }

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
    }
});
