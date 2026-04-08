<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .invoice-header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table th { background-color: #f2f2f2; }
        .total { text-align: right; margin-top: 20px; font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-header">
        <h1>ISI BURGER 🍔</h1>
        <p>Facture de la commande #{{ $commande->id }}</p>
        <p>Date : {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <p><strong>Client :</strong> {{ $commande->user->name }}</p>

    <table class="table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commande->produits as $produit)
            <tr>
                <td>{{ $produit->nom }}</td>
                <td>{{ $produit->pivot->quantite }}</td>
                <td>{{ number_format($produit->prix, 0) }} F</td>
                <td>{{ number_format($produit->prix * $produit->pivot->quantite, 0) }} F</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        TOTAL : {{ number_format($commande->total, 0) }} FCFA
    </div>

    <div style="margin-top: 50px; text-align: center; font-size: 12px;">
        Merci de votre confiance ! ISI BURGER - Cité Keur Gorgui.
    </div>
</body>
</html>