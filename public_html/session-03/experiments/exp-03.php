<?php
/**
 * Experiment 03 - strict types.
 *
 * Project:         session-03
 * Filename:        exp-03.php
 * Author:          Josef Meyer <https://github.com/jofish920>
 * Date created:    2025-08-06
 * Version:         0.0
 */

declare(strict_types=1);

$count = 0;
$name = "Isaac";
$total = 0.0;

function with_label(string $label, string $value)
{
    return htmlspecialchars($label) . ": " . htmlspecialchars($value);
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div>
        <?= "Total: $total | Count: $count | Name: $name" ?>
    </div>
    <div>
        <?= with_label("Name", $name) ?>
    </div>
</body>
</html>
