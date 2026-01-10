@extends('layouts.app')

@section('content')
    <div class="container"
        style="max-width: 900px; margin: 0 auto; padding: 60px 20px; font-family: sans-serif; line-height: 1.6; color: #333;">

        <h1 style="font-size: 2.5rem; font-weight: 900; margin-bottom: 40px; text-transform: uppercase;">Conditions
            Générales de Vente</h1>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 1 - Objet</h2>
            <p>Les présentes Conditions Générales de Vente (ci-après "CGV") régissent les relations contractuelles entre la
                société <strong>CUBE France</strong> (ci-après le "Vendeur") et toute personne passant commande sur le site
                (ci-après le "Client").</p>
            <p>Toute commande passée sur ce site implique l'adhésion entière et sans réserve du Client aux présentes CGV.
            </p>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 2 - Produits et Disponibilité</h2>
            <p>Les produits proposés à la vente sont ceux figurant sur le site au jour de la consultation par le Client
                (Vélos, Accessoires, Équipements). Chaque produit est accompagné d'un descriptif (fiche technique,
                millésime, taille, couleur).</p>
            <p>Les photographies illustrant les produits n'entrent pas dans le champ contractuel. Si des erreurs s'y sont
                introduites, la responsabilité de CUBE ne pourra être engagée.</p>
            <p><strong>Stock :</strong> Nos offres de produits sont valables dans la limite des stocks disponibles.
                L'indication de la disponibilité des produits est fournie au moment de la passation de la commande.</p>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 3 - Prix</h2>
            <p>Les prix de nos produits sont indiqués en <strong>Euros (€)</strong> toutes taxes comprises (TTC), tenant
                compte de la TVA applicable au jour de la commande.</p>
            <p>CUBE se réserve le droit de modifier ses prix à tout moment, mais le produit sera facturé sur la base du
                tarif en vigueur au moment de la validation de la commande.</p>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 4 - Commande et Paiement</h2>
            <p>Le Client valide sa commande après avoir vérifié son panier et accepté les présentes CGV. Cette validation
                vaut signature et acceptation des opérations effectuées.</p>
            <p>Le paiement s'effectue comptant lors de la commande par carte bancaire ou tout autre moyen proposé sur le
                site. La commande ne sera expédiée qu'après validation complète du paiement.</p>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 5 - Livraison</h2>
            <p>Les produits sont livrés à l'adresse de livraison indiquée au cours du processus de commande. Le délai moyen
                de livraison est de 3 à 5 jours ouvrés pour la France métropolitaine.</p>
            <p>Lors de la réception du colis, il appartient au Client de vérifier l'état de l'emballage et la conformité du
                produit en présence du transporteur.</p>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 6 - Droit de Rétractation</h2>
            <p>Conformément aux dispositions légales en vigueur (Code de la consommation), le Client dispose d'un délai de
                <strong>14 jours</strong> à compter de la réception de ses produits pour exercer son droit de rétractation
                sans avoir à justifier de motifs ni à payer de pénalité.</p>
            <p>En cas d'exercice du droit de rétractation, le Vendeur procède au remboursement des sommes versées dans un
                délai de 14 jours suivant la notification de la demande et le retour des marchandises.</p>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 7 - Garanties</h2>
            <p>Tous nos vélos bénéficient de la garantie légale de conformité et de la garantie contre les vices cachés.</p>
            <ul>
                <li><strong>Cadres :</strong> Garantis 6 ans.</li>
                <li><strong>Pièces et composants :</strong> Garantis 2 ans (hors pièces d'usure comme les pneus, freins,
                    chaîne).</li>
            </ul>
        </section>

        <section style="margin-bottom: 30px;">
            <h2
                style="font-size: 1.5rem; color: #e30613; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                Article 8 - Données Personnelles</h2>
            <p>Les informations recueillies lors de la création du compte client (Nom, Prénom, Email) sont nécessaires pour
                la gestion de la commande et l'établissement des factures. Elles ne sont ni vendues, ni transmises à des
                tiers sans consentement.</p>
            <p>Conformément au RGPD, vous disposez d'un droit d'accès, de rectification et de suppression de vos données
                personnelles depuis votre espace client.</p>
        </section>

    </div>
@endsection