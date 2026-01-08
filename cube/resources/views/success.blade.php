
<style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .success-card {
        padding: 40px;
        border-radius: 12px;
        text-align: center;
        max-width: 400px;
        width: 90%;
    }
    .icon-container {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center; 
        justify-content: center;
        margin: auto ;
    }
    .checkmark {
        color: red;
        font-size: 40px;
    }
    .btn-home {
        background-color: red;
        color: white;
        padding: 12px 24px;
        border-radius: 6px;
        display: inline-block;
    }
</style>

<div class="success-card">
    <div class="icon-container">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
    </div>

    <h1>Paiement réussi !</h1>
    <p>Merci pour votre commande. Elle a bien été prise en compte et sera traitée dans les plus brefs délais.</p>

    <a href="{{ url('/') }}" class="btn-home">
        Retour à l'accueil
    </a>
</div>