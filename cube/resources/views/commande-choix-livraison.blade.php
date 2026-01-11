<div style="display: flex; gap: 40px; justify-content: center; margin-top: 50px;">
    
    <div style="border: 2px solid #ccc; padding: 20px; border-radius: 10px; text-align: center; width: 300px;">
        <h2>🏠</h2>
        <h1>Livraison à domicile</h1>
        <p>Recevez votre commande directement chez vous.</p>
        <a href="{{ route('commande.livraisonDomicile') }}" 
           style="display: inline-block; background: blue; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
           Choisir ce mode
        </a>
    </div>

    <div style="border: 2px solid #ccc; padding: 20px; border-radius: 10px; text-align: center; width: 300px;">
        <h2>🏬</h2>
        <h1>Retrait en magasin</h1>
        <p>Récupérez votre commande chez l'un de nos revendeurs.</p>
        <a href="{{ route('commande.livraisonRevendeur') }}" 
           style="display: inline-block; background: green; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
           Choisir ce mode
        </a>
    </div>

</div>