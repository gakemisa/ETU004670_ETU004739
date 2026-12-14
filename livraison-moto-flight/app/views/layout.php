<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Livraison moto</title>
<style>
body{font-family:system-ui,sans-serif;max-width:1000px;margin:2rem auto;padding:0 1rem;color:#222}
nav a{margin-right:1rem;font-weight:bold}
table{width:100%;border-collapse:collapse;margin-bottom:1.5rem}
th,td{padding:.4rem;border-bottom:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}
a{color:#222E76}
h2{margin-top:2rem;color:#222E76}
form.ligne{display:flex;gap:.6rem;flex-wrap:wrap;align-items:flex-end;margin-bottom:1rem}
form.ligne label{display:flex;flex-direction:column;font-size:.9rem}
.erreur{color:#b00;font-weight:bold}
.num{text-align:right}
</style>
</head>
<body>
<nav>
  <a href="/tournees">Tournées</a>
  <a href="/motos">Motos</a>
  <a href="/pannes">Pannes</a>
  <a href="/rapports/journalier">Journalier</a>
  <a href="/rapports/benefices">Bénéfices</a>
  <a href="/salaires">Salaires</a>
</nav>
<hr>
<?= $content ?>
</body>
</html>
