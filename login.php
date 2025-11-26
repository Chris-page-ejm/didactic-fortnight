<?php
require_once 'db.php';
require_once 'functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_or_user = trim($_POST['email_or_user'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email_or_user === '' || $password === '') {
        $errors[] = 'Completa todos los campos.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([$email_or_user, $email_or_user]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: protected.php');
            exit;
        } else {
            $errors[] = 'Credenciales inválidas.';
        }
    }
}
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
  <title>Iniciar sesión - Galería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card { border-radius: 15px; }
    input { height: 45px; }
  </style>

</head>
<body class="bg-light">
  <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M5T472LT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h3 class="card-title">Iniciar sesión</h3>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                  <li><?php echo e($err); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="">
            <div class="mb-3">
              <label class="form-label">Email o Usuario</label>
              <input class="form-control" name="email_or_user" required value="<?php echo e($_POST['email_or_user'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" class="form-control" name="password" required>
            </div>
            <button class="btn btn-primary" type="submit">Entrar</button>
            <a href="register.php" class="btn btn-link">Crear una cuenta</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>

