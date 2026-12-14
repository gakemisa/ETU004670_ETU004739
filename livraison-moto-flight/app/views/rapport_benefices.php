<?php ob_start(); ?>
<h1>Bénéfices</h1>
<p>Bénéfice d'une tournée = recette − carburant.</p>

<h2>2. Bénéfice total par moto</h2>
<table>
  <tr><th>Moto</th><th class="num">Bénéfice (Ar)</th></tr>
  <?php foreach ($parMoto as $m): ?>
  <tr><td><?= htmlspecialchars($m['moto']) ?></td><td class="num"><?= number_format($m['benefice'], 0, ',', ' ') ?></td></tr>
  <?php endforeach; ?>
</table>

<h2>3. Bénéfice total par jour</h2>
<table>
  <tr><th>Jour</th><th class="num">Bénéfice (Ar)</th></tr>
  <?php foreach ($parJour as $j): ?>
  <tr><td><?= htmlspecialchars($j['jour']) ?></td><td class="num"><?= number_format($j['benefice'], 0, ',', ' ') ?></td></tr>
  <?php endforeach; ?>
</table>

<h2>4. Tournée la plus rentable de chaque jour</h2>
<table>
  <tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Zone</th><th class="num">Bénéfice (Ar)</th></tr>
  <?php foreach ($plusRentables as $r): ?>
  <tr>
    <td><?= htmlspecialchars($r['jour']) ?></td>
    <td><?= htmlspecialchars($r['moto']) ?></td>
    <td><?= htmlspecialchars($r['livreur']) ?></td>
    <td><?= htmlspecialchars($r['zone']) ?></td>
    <td class="num"><?= number_format($r['benefice'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
