<?php ob_start(); ?>
<h1>Pannes</h1>
<?php if (!empty($erreur)): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

<h2>Enregistrer une panne</h2>
<form method="post" action="/pannes" class="ligne">
  <label>Moto
    <select name="moto_id" required>
      <?php foreach ($motos as $m): ?>
        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Du <input type="date" name="date_debut" required></label>
  <label>Au (inclus) <input type="date" name="date_fin" required></label>
  <button>Enregistrer</button>
</form>

<table>
  <tr><th>Moto</th><th>Du</th><th>Au</th></tr>
  <?php foreach ($pannes as $p): ?>
  <tr>
    <td><?= htmlspecialchars($p['moto']) ?></td>
    <td><?= htmlspecialchars($p['date_debut']) ?></td>
    <td><?= htmlspecialchars($p['date_fin']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>

<h2>Motos disponibles à une date</h2>
<form method="get" action="/pannes" class="ligne">
  <label>Date <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required></label>
  <button>Afficher</button>
</form>
<?php if ($disponibles !== null): ?>
<table>
  <tr><th>Moto disponible le <?= htmlspecialchars($date) ?></th></tr>
  <?php foreach ($disponibles as $d): ?>
  <tr><td><?= htmlspecialchars($d['immatriculation']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>

<h2>Taux de pannes par mois</h2>
<p>Une moto doit travailler 25 jours par mois : taux = jours de panne / 25 × 100.</p>
<form method="get" action="/pannes" class="ligne">
  <label>Mois <input type="month" name="mois" value="<?= htmlspecialchars($mois) ?>" required></label>
  <button>Calculer</button>
</form>
<?php if ($taux !== null): ?>
<table>
  <tr><th>Moto</th><th class="num">Jours en panne</th><th class="num">Taux de pannes</th></tr>
  <?php foreach ($taux as $t): ?>
  <tr>
    <td><?= htmlspecialchars($t['moto']) ?></td>
    <td class="num"><?= $t['jours_panne'] ?></td>
    <td class="num"><?= number_format($t['taux'], 2, ',', ' ') ?> %</td>
  </tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
