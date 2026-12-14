<?php ob_start(); ?>
<h1>Tournées</h1>
<?php if (!empty($erreur)): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

<h2>Nouvelle tournée</h2>
<form method="post" action="/tournees" class="ligne">
  <label>Moto
    <select name="moto_id" required>
      <?php foreach ($motos as $m): ?>
        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Livreur
    <select name="livreur_id" required>
      <?php foreach ($livreurs as $l): ?>
        <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nom'] . ' ' . $l['prenom']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Dépôt de départ
    <select name="depot_id" required>
      <?php foreach ($depots as $d): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Zone de livraison
    <select name="zone_id" required>
      <?php foreach ($zones as $z): ?>
        <option value="<?= $z['id'] ?>"><?= htmlspecialchars($z['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Début <input type="datetime-local" name="date_debut" required></label>
  <label>Fin <input type="datetime-local" name="date_fin" required></label>
  <label>Recette (Ar) <input type="number" name="recette" min="0" step="1" required></label>
  <label>Carburant (Ar) <input type="number" name="carburant" min="0" step="1" required></label>
  <button>Enregistrer</button>
</form>

<h2>Tournées enregistrées</h2>
<table>
  <tr>
    <th>Début</th><th>Fin</th><th>Moto</th><th>Livreur</th><th>Trajet</th>
    <th class="num">Km</th><th class="num">Recette</th><th class="num">Carburant</th><th class="num">Bénéfice</th>
  </tr>
  <?php foreach ($tournees as $t): ?>
  <tr>
    <td><?= htmlspecialchars($t['date_debut']) ?></td>
    <td><?= htmlspecialchars($t['date_fin']) ?></td>
    <td><?= htmlspecialchars($t['moto']) ?></td>
    <td><?= htmlspecialchars($t['livreur']) ?></td>
    <td><?= htmlspecialchars($t['depot']) ?> → <?= htmlspecialchars($t['zone']) ?></td>
    <td class="num"><?= $t['km'] ?></td>
    <td class="num"><?= number_format($t['recette'], 0, ',', ' ') ?></td>
    <td class="num"><?= number_format($t['carburant'], 0, ',', ' ') ?></td>
    <td class="num"><?= number_format($t['recette'] - $t['carburant'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
