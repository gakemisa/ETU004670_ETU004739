<?php ob_start(); ?>
<h1>Motos</h1>
<p>Le versement minimum sert à savoir si le livreur touche 25 % (versement supérieur ou égal) ou 8 % (inférieur).</p>
<table>
  <tr><th>Immatriculation</th><th class="num">Versement minimum (Ar)</th><th>Modifier</th></tr>
  <?php foreach ($motos as $m): ?>
  <tr>
    <td><?= htmlspecialchars($m['immatriculation']) ?></td>
    <td class="num"><?= number_format($m['versement_min'], 0, ',', ' ') ?></td>
    <td>
      <form method="post" action="/motos/<?= $m['id'] ?>/versement" class="ligne" style="margin:0">
        <input type="number" name="versement_min" min="0" step="1" value="<?= (int) $m['versement_min'] ?>" required>
        <button>Mettre à jour</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
