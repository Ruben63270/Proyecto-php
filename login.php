<?php
session_start();

// Idiomas y traducciones básicas
$traducciones = [
    'es' => ['titulo' => 'Iniciar sesión', 'usuario' => 'Usuario', 'clave' => 'Contraseña', 'entrar' => 'Entrar', 'error' => 'Usuario o contraseña incorrectos.'],
    'en' => ['titulo' => 'Login', 'usuario' => 'User', 'clave' => 'Password', 'entrar' => 'Log in', 'error' => 'Incorrect username or password.'],
    'fr' => ['titulo' => 'Connexion', 'usuario' => 'Utilisateur', 'clave' => 'Mot de passe', 'entrar' => 'Se connecter', 'error' => 'Utilisateur ou mot de passe incorrect.']
];

// Idioma (por parámetro)
$lang = $_GET['lang'] ?? 'es';
if (!isset($traducciones[$lang])) $lang = 'es';
$t = $traducciones[$lang];

// Credenciales correctas
$USER = 'admin';
$PASS = '1234';


// Intentos
if (!isset($_SESSION['intentos'])) $_SESSION['intentos'] = 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['usuario'] ?? '';
    $p = $_POST['clave'] ?? '';
    
    if ($u === $USER && $p === $PASS) {
        $_SESSION['usuario'] = $u;
        $_SESSION['intentos'] = 0;
        header('Location: inicio.html');
        exit;

 
    } else {
        $_SESSION['intentos']++;
        if ($_SESSION['intentos'] >= 3) {
            header('Location: error.php');
            exit;
        }
        $error = $t['error'] . ' (' . (3 - $_SESSION['intentos']) . ' intento(s) restante(s))';
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $t['titulo'] ?></title>
    <style>
        body { font-family: sans-serif; display: flex; height: 100vh; justify-content: center; align-items: center; background: #f0f0f0; }
        form { background: white; padding: 20px; border-radius: 10px; width: 250px; box-shadow: 0 0 10px #ccc; }
        input, button { width: 100%; margin-top: 10px; padding: 8px; }
        .error { color: red; margin-top: 10px; font-size: 0.9em; }
        .langs { text-align: right; margin-bottom: 10px; }
        .langs a { margin-left: 5px; text-decoration: none; }
    </style>
</head>
<body>
<form method="post">
    <div class="langs">
        <a href="?lang=es">ES</a> | 
        <a href="?lang=en">EN</a> | 
        <a href="?lang=fr">FR</a>
    </div>
    <h3><?= $t['titulo'] ?></h3>
    <input type="text" name="usuario" placeholder="<?= $t['usuario'] ?>" required>
    <input type="password" name="clave" placeholder="<?= $t['clave'] ?>" required>
    <button type="submit"><?= $t['entrar'] ?></button>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
</form>
</body>
</html>
