<!doctype html>
<html>
<head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans, Arial}
.header{display:flex;justify-content:space-between;margin-bottom:20px}
.table{width:100%;border-collapse:collapse}
.table th,.table td{border:1px solid #ddd;padding:8px}
</style></head>
<body>
  <div class="header">
    <div>
      <h2>Gestion Ventes Pro</h2>
      <div>Adresse fictive</div>
    </div>
    <div>
      <strong>Facture #{{ $sale->id }}</strong><br>
      Date: {{ $sale->date->format('Y-m-d H:i') }}
    </div>
  </div>

  <div>
    <strong>Client :</strong> {{ $sale->client->name ?? '—' }}<br>
    <strong>Total :</strong> {{ $sale->totalAmount }}
  </div>

  <table class="table" style="margin-top:12px">
    <thead><tr><th>Produit</th><th>Qté</th><th>PU</th><th>Subtotal</th></tr></thead>
    <tbody>
      @foreach($sale->orderLines as $line)
      <tr>
        <td>{{ $line->product->marque ?? '—' }} {{ $line->product->modele ?? '' }}</td>
        <td>{{ $line->quantity }}</td>
        <td>{{ $line->unitPrice }}</td>
        <td>{{ $line->subtotal }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <h3 style="text-align:right">Total: {{ $sale->totalAmount }}</h3>
</body>
</html>
