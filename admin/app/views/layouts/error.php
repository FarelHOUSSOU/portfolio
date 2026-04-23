<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>404 — Page introuvable</title>
<style>
  body { background: #050B18; color: #F5F7FF; font-family: 'Inter', sans-serif;
         display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
  .box { text-align: center; }
  h1   { font-size: 5rem; color: #2F6BFF; margin: 0; }
  p    { color: #B7C2E0; margin: 1rem 0 2rem; }
  a    { color: #3DA5FF; text-decoration: none; border-bottom: 1px solid rgba(61,165,255,.3); }
</style>
</head>
<body>
  <div class="box">
    <h1>404</h1>
    <p>Cette page n'existe pas.</p>
    <a href="<?= defined('ADMIN_URL') ? ADMIN_URL . '/index.php' : '/admin/index.php' ?>">← Retour au tableau de bord</a>
  </div>
</body>
</html>
