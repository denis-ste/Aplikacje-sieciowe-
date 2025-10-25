<?php /** @var array $menu */ ?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <title>Zamówienie Fast-Food</title>
  <link rel="stylesheet" href="/public/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Złóż zamówienie</h1>

<form method="post" action="/">
  <input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'] ?? '', ENT_QUOTES)?>">

  <fieldset>
    <legend>Dane kontaktowe (opcjonalnie)</legend>
    <label>Imię i nazwisko:
      <input type="text" name="name" maxlength="100">
    </label>
    <label>Telefon:
      <input type="tel" name="phone" maxlength="20" pattern="[0-9+\s-]*">
    </label>
  </fieldset>

  <fieldset>
    <legend>Menu</legend>
    <table>
      <thead><tr><th>Pozycja</th><th>Cena (zł)</th><th>Ilość</th></tr></thead>
      <tbody>
      <?php foreach ($menu as $id => [$label, $price]): ?>
        <tr>
          <td><?=htmlspecialchars($label)?></td>
          <td><?=number_format((float)$price, 2, ',', ' ')?></td>
          <td>
            <input type="number" name="qty[<?=htmlspecialchars($id)?>]" min="0" step="1" value="0" inputmode="numeric">
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </fieldset>

  <button type="submit">Podsumuj zamówienie</button>
</form>
</body>
</html>
