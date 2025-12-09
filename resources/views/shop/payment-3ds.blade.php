@extends('layout.app')

@section('title', 'Vérification 3D Secure')

@section('content')
<div class="payment-3ds">
    <div class="payment-3ds__container">
        <h1 class="payment-3ds__title">Vérification de sécurité supplémentaire</h1>

        <p class="payment-3ds__info">
            Pour des raisons de sécurité, votre banque demande une vérification supplémentaire.
            Veuillez suivre les instructions ci-dessous pour compléter votre paiement.
        </p>

        <div class="payment-3ds__card">
            <div class="secure-container">
                <!-- Le contenu de 3D Secure sera chargé ici par Stripe -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialisation de Stripe
        const stripe = Stripe('{{ config("services.stripe.key") }}');

        // Récupération de l'ID de l'intention de paiement
        const clientSecret = '{{ $intent->client_secret }}';

        // Gestion de l'authentification 3D Secure
        stripe.handleCardAction(clientSecret)
            .then(function(result) {
                if (result.error) {
                    // Affichage de l'erreur
                    document.querySelector('.secure-container').innerHTML = `
                        <div class="error-message">
                            ${result.error.message}
                        </div>
                        <a href="{{ route('payment.show', $order) }}" class="btn btn-primary">
                            Retour au paiement
                        </a>
                    `;
                } else {
                    // Redirection vers le processus de paiement
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('payment.process', $order) }}';

                    // Ajout du token CSRF
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    form.appendChild(csrfToken);

                    // Ajout de la méthode de paiement
                    const paymentMethod = document.createElement('input');
                    paymentMethod.type = 'hidden';
                    paymentMethod.name = 'payment_method';
                    paymentMethod.value = 'card';
                    form.appendChild(paymentMethod);

                    // Ajout de l'ID d'intention de paiement
                    const intentInput = document.createElement('input');
                    intentInput.type = 'hidden';
                    intentInput.name = 'payment_intent_id';
                    intentInput.value = '{{ $intent->id }}';
                    form.appendChild(intentInput);

                    // Soumission du formulaire
                    document.body.appendChild(form);
                    form.submit();
                }
            });
    });
</script>
@endpush
@endsection
