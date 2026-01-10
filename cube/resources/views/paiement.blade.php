

@extends('layouts.app')

<link rel="stylesheet" href="{{asset('css/stylePaiement.css')}}">


@section('content')
    <div class="checkout-container">

        <div id="secPaiement">
            <form id="formPaiement">
                <h2>Payer la commande</h2>
                <p style="white-space: nowrap; display: flex; align-items: center;">Mode de paiement sécurisé <x-infobulle style="display: inline-block;" tooltip="Le paiement est assuré par le prestataire Stripe"/></p>
                <div id="divModePaiement"></div>
                <button id="submit">
                    Payer {{$totalFinal }} €
                </button>
                <div id="error-message"></div>
            </form>
        </div>

        <div id="secRecap">
            <h3>Votre Panier</h3>
            <div>
                <span>Sous-total</span>
                <span>{{$prixTotal }} €</span>
            </div>
            @if($remise)
                <div>
                    <span>Remise appliquée</span>
                    <span>- {{ $remise }} €</span>
                </div>
            @endif

            <div>
                <span>Livraison</span>
                <span>
                    {{ $fraisLivraison }} €
                </span>
            </div>
            <div>
                <span>Total à payer</span>
                <span>{{ $totalFinal }} €</span>
            </div>
        </div>

    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        document.addEventListener("DOMContentLoaded", async () => {
            // Initialisation stripe avec clé publique
            const stripe = Stripe("{{ env('STRIPE_KEY') }}");
            const elements = stripe.elements({ clientSecret: "{{ $clientSecret }}" });
            elements.create('payment').mount('#divModePaiement');
            const form = document.getElementById('formPaiement');
            const submitBtn = document.getElementById('submit');

            //Lorsque l'utilisateur clique sur le bouton de validation
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const { error } = await stripe.confirmPayment({
                    elements,
                    confirmParams: { return_url: "{{ route('paiement.succes') }}" },
                });
            });
        });
    </script>
@endsection