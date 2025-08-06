<?php
/**
 * Experiment 01 - variables.
 *
 * Project:         session-03
 * Filename:        exp-01.php
 * Author:          Josef Meyer <https://github.com/jofish920>
 * Date created:    2025-08-06
 * Version:         0.0
 */

/*
 * Variables
 * ---------
 * start with "$", then [_a-z], then [_a-z0-9].
 * camel case preferred, snake case allowed.
 * be consistent!
 */
$count = 0;
$total_cost = 23.5;
$name1 = 'Jaques d\'Carre';
$name2 = "Jaques d'Carre";
$user = $_REQUEST['user'] ?? "Anon";

/*
 * Arithmetic
 * ----------
 * Operators + - * / %
 */

$count += 1;
$count++;
$count *= 3;
$count /= 2;

/*
 * String Concatenation
 * --------------------
 */

$given_name = "Crystal Chantelle";
$family_name = "Leer";

$full_name = $given_name . " " . $family_name;

/*
 * String Interpolation
 * --------------------
 */
$full_name_2 = "${given_name} ${family_name}";  // preferred

$full_name_2 = "$given_name $family_name";

?>

<!doctype html>
<html lang="en_AU">
<head>
    <title>Experiment 1</title>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
</head>
<body>
<div class="flex flex-col gap-4">
    <?php
        echo '<h1>Experiment 01</h1>';
        echo "<pre>count = ${count}</pre>";
        echo "<pre>name1 = ${name1}</pre>";
        echo "<pre>name2 = ${name2}</pre>";
        echo "<pre>full_name = ${full_name}</pre>";
    ?>
</div>
</body>
</html>
