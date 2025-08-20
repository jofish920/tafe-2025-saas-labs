<?php
/**
 * Eperiment 04 - built-in functions
 *
 * Project:         session-03
 * Filename:        exp-04.php
 * Author:          Josef Meyer <https://github.com/jofish920>
 * Date created:    2025-08-06
 * Version:         0.0
 */
$prices = [3, 7, 1, 4, 2];
$total = array_sum($prices);
$sorted = [... $prices];

sort($sorted);

$associative_1 = [
    'key' => 'value',
];

function show_array_1($name, $items): void
{
    $count = count($items);
    $content = htmlspecialchars($name);
    print("<pre>$content = [");
    if ($count > 0)
    {
        print(htmlspecialchars($items[0]));
        for ($index = 1; $index < $count; ++$index)
        {
            $content = ", " . htmlspecialchars($items[$index]);
            print($content);
        }
    }
    echo "]</pre>";
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Experiment 04</title>
</head>
<body>
    <?php
    show_array_1("sorted", $sorted);
    echo "<pre>sorted = " . implode(", ", $sorted) . "</pre>";
    show_array_1("prices = ", $prices);
    ?>
</body>
</html>
