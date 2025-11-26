<?php
require_once 'db.php';
require_once 'functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');
    if ($content === '') {
        $errors[] = 'La entrada no puede estar vacía.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO posts (user_id, content) VALUES (?, ?)');
        $stmt->execute([$user_id, $content]);
        header('Location: protected.php');
        exit;
    }
}

$stmt = $pdo->query('
    SELECT posts.*, users.username 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    ORDER BY posts.created_at DESC
');
$posts = $stmt->fetchAll();

?>

<!doctype html>
<html lang="es">
<head>
  <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M5T472LT');</script>
<!-- End Google Tag Manager -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mi espacio - Galería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M5T472LT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Galería</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">Hola, <?php echo e($username); ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Salir</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row">
    <div class="col-md-8">
      <div class="card mb-4">
        <div class="card-body">
          <h5>Crear entrada</h5>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <form method="post" action="">
            <div class="mb-3">
              <textarea name="content" rows="6" 
                class="form-control"
                style="resize: vertical; max-height: 300px; overflow-y:auto;"
                placeholder="Escribe aquí...">
              </textarea>
            </div>
            <button class="btn btn-primary" type="submit">Publicar</button>
          </form>
        </div>
      </div>

      <h5>Tus entradas</h5>
      <?php if (empty($posts)): ?>
        <p class="text-muted">No tienes entradas aún.</p>
      <?php else: ?>
        <?php foreach ($posts as $p): ?>
<div class="card mb-3">
    <div class="card-body">
        <strong><?php echo e($p['username']); ?>:</strong>
        <p class="mb-1"><?php echo nl2br(e($p['content'])); ?></p>
        <small class="text-muted">Publicado: <?php echo e($p['created_at']); ?></small>
    </div>
</div>
<?php endforeach; ?>

      <?php endif; ?>
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h6>Información</h6>
          <p class="mb-0">Aquí puedes escribir notas o descripciones visibles solo para ti.</p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
