<?php
session_start();
$lang = $_GET['lang'] ?? 'es';
if (!in_array($lang, ['es','en','fr'])) $lang = 'es';

$T = [
  'es' => [
    'title' => 'Error de acceso',
    'msg' => 'Has excedido el número de intentos. Vuelve a intentarlo más tarde.',
    'back' => 'Volver al login'
  ],
  'en' => [
    'title' => 'Access error',
    'msg' => 'You have exceeded the number of attempts. Try again later.',
    'back' => 'Back to login'
  ],
  'fr' => [
    'title' => 'Erreur d\'accès',
    'msg' => 'Nombre de tentatives dépassé. Réessayez plus tard.',
    'back' => 'Retour à la connexion'
  ]
];
$tr = $T[$lang];
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($tr['title']); ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="page-bg">
    <div class="card small">
      <h2><?php echo htmlspecialchars($tr['title']); ?></h2>
      <p class="error"><?php echo htmlspecialchars($tr['msg']); ?></p>
      <p><a class="btn" href="login.php?lang=<?php echo $lang; ?>"><?php echo htmlspecialchars($tr['back']); ?></a></p>
    </div>
  </div>
</body>
</html>
