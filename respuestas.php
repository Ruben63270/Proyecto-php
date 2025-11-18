<?php
// Recoger las respuestas
$p1 = $_GET["p1"] ?? "";
$p2 = $_GET["p2"] ?? "";
$p3 = $_GET["p3"] ?? "";
$p4 = $_GET["p4"] ?? "";
$p5 = $_GET["p5"] ?? "";
$p6 = strtolower(trim($_GET["p6"] ?? ""));
$p7 = $_GET["p7"] ?? "";
$p8 = $_GET["p8"] ?? "";
$p9 = $_GET["p9"] ?? "";
$p10 = strtolower(trim($_GET["p10"] ?? ""));

$score = 0;

// Corrección
if ($p1 == "windows") $score++;
if ($p2 == "iphone") $score++;
if ($p3 == "cpu") $score++;
if ($p4 == 8) $score++;
if ($p5 == "amd") $score++;
if ($p6 == "android") $score++;
if ($p7 == "monitor") $score++;
if ($p8 == 8) $score++;
if ($p9 == "ram") $score++;
if ($p10 == "microsoft") $score++;

// Mostrar resultados
echo "<h1>Resultados del Cuestionario</h1>";
echo "<p>Has acertado <strong>$score</strong> de 10 preguntas.</p>";

?>
