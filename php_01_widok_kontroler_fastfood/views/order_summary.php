<?php /** @var array $result */ ?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <title>Podsumowanie zamówienia</title>
  <link rel="stylesheet" href="/public/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Podsumowanie zamówienia</h1>

<?php if (!empty($result['clientName']) || !empty($result['clientPhone'])): ?>
  <p>
    Klient:
    <?= htmlspecialchars($result['clientName'] ?: '—') ?>,
    tel: <?= htmlspecialchars($result['clientPhone'] ?: '—') ?>
  </p>
<?php endif; ?>

<?php if (empty($result['items'])): ?>
  <p>Nie wybrano żadnych pozycji. <a href="/">Wróć do menu</a></p>
<?php else: ?>
  <table>
    <thead><tr><th>Pozycja</th><th>Ilość</th><th>Cena</th><th>Suma</th></tr></thead>
    <tbody>
    <?php foreach ($result['items'] as $it): ?>
      <tr>
        <td><?=htmlspecialchars($it['name'])?></td>
        <td><?= (int)$it['qty'] ?></td>
        <td><?= number_format((float)$it['price'], 2, ',', ' ') ?></td>
        <td><?= number_format((float)$it['line'], 2, ',', ' ') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr><th colspan="3" style="text-align:right">Razem:</th>
          <td><?= number_format((float)$result['subtotal'], 2, ',', ' ') ?></td></tr>
      <tr><th colspan="3" style="text-align:right">Dostawa:</th>
          <td><?= number_format((float)$result['delivery'], 2, ',', ' ') ?></td></tr>
      <tr><th colspan="3" style="text-align:right">Do zapłaty:</th>
          <td><strong><?= number_format((float)$result['total'], 2, ',', ' ') ?></strong></td></tr>
    </tfoot>
  </table>
  <p><a href="/">Złóż kolejne zamówienie</a></p>
<?php endif; ?>
</body>
</html>
