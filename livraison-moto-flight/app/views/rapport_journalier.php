<?php ob_start(); ?>
<h1>1. Liste par jour : motos, livreurs, kilomètres, recette et carburant</h1>
<table>
  <tr>
    <th>Jour</th><th>Moto</th><th>Livreur</th>
    <th class="num">Km effectués</th><th class="num">Recette (Ar)</th><th class="num">Carburant (Ar)</th>
  </tr>
  <?php foreach ($lignes as $l): ?>
  <tr>
    <td><?= htmlspecialchars($l['jour']) ?></td>
    <td><?= htmlspecialchars($l['moto']) ?></td>
    <td><?= htmlspecialchars($l['livreur']) ?></td>
    <td class="num"><?= $l['km'] ?></td>
    <td class="num"><?= number_format($l['recette'], 0, ',', ' ') ?></td>
    <td class="num"><?= number_format($l['carburant'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
