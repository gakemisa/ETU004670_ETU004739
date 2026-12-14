<?php ob_start(); ?>
<h1>Salaires des livreurs</h1>
<?php if (!empty($erreur)): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<p>Versement = recettes de la moto pour la journée. Le livreur touche le taux « atteint » si le versement est supérieur ou égal au versement minimum de la moto, sinon le taux « non atteint ».</p>

<h2>Salaire journalier de chaque livreur</h2>
<table>
  <tr><th>Jour</th><th>Livreur</th><th class="num">Versement (Ar)</th><th class="num">Salaire (Ar)</th></tr>
  <?php foreach ($salaires as $s): ?>
  <tr>
    <td><?= htmlspecialchars($s['jour']) ?></td>
    <td><?= htmlspecialchars($s['livreur']) ?></td>
    <td class="num"><?= number_format($s['versement'], 0, ',', ' ') ?></td>
    <td class="num"><?= number_format($s['salaire'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>

<h2>Taux en vigueur</h2>
<table>
  <tr><th>À partir du</th><th class="num">Taux atteint</th><th class="num">Taux non atteint</th></tr>
  <?php foreach ($taux as $t): ?>
  <tr>
    <td><?= htmlspecialchars($t['date_effet']) ?></td>
    <td class="num"><?= $t['taux_atteint'] * 100 ?> %</td>
    <td class="num"><?= $t['taux_non_atteint'] * 100 ?> %</td>
  </tr>
  <?php endforeach; ?>
</table>

<h2>Nouveau taux (à partir d'une date)</h2>
<p>On ajoute un nouveau taux au lieu de modifier l'ancien : les salaires des jours précédents ne changent pas.</p>
<form method="post" action="/salaires/taux" class="ligne">
  <label>À partir du <input type="date" name="date_effet" required></label>
  <label>Taux atteint (%) <input type="number" name="taux_atteint" min="0" max="100" step="0.01" value="25" required></label>
  <label>Taux non atteint (%) <input type="number" name="taux_non_atteint" min="0" max="100" step="0.01" value="8" required></label>
  <button>Ajouter</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
