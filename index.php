<?php
session_start();
require_once 'db.php';
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galería de Paisajes</title>

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-M5T472LT');</script>

<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXX12345"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-XXXXX12345');
</script>

<style>
html { scroll-behavior: smooth; }
#scrollTopBtn { position: fixed; bottom: 20px; right: 20px; display: none; z-index: 999; }
.card:hover { transform: translateY(-5px); transition: 0.3s; }
</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M5T472LT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<header class="bg-primary text-white py-4">
<div class="container d-flex justify-content-between align-items-center">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSh-XV4wt-ATv4d-MfpInAelYff44--dGU_Ug&s"
style="width: 350px; height: 80px;">
<div>
<?php if(isLoggedIn()): ?>
<a href="protected.php" class="btn btn-light btn-sm me-2">Mi espacio</a>
<a href="logout.php" class="btn btn-warning btn-sm">Salir</a>
<?php else: ?>
<a href="login.php" class="btn btn-light btn-sm me-2">Iniciar Sesión</a>
<a href="register.php" class="btn btn-warning btn-sm">Registrarse</a>
<?php endif; ?>
</div>
</div>
</header>

<div class="container py-5">
<h2 class="mb-4">Galería destacada</h2>
<div class="row">
<?php
// Ejemplo de cards de muestra
for($i=1; $i<=6; $i++): ?>
<div class="col-md-4 mb-4">
<div class="card shadow">
<img src="https://picsum.photos/seed/<?php echo $i; ?>/400/250" class="card-img-top" alt="Paisaje <?php echo $i; ?>">
<div class="card-body">
<h5 class="card-title">Paisaje <?php echo $i; ?></h5>
<p class="card-text text-muted">Descripción breve del paisaje.</p>
</div>
</div>
</div>
<?php endfor; ?>
</div>
</div>

<button id="scrollTopBtn" class="btn btn-primary">↑</button>

<script>
const btn = document.getElementById("scrollTopBtn");
window.onscroll = () => { btn.style.display = window.scrollY > 300 ? "block" : "none"; };
btn.onclick = () => window.scrollTo({top:0, behavior:"smooth"});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
