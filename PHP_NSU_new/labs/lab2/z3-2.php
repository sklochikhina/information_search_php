<html>
<head>
    <title>Таблица сложения</title>
</head>
<body>

<?php
    $color = "blue";   // цвет цифр сверху и слева

    echo "<table border=\"1\" cellpadding=\"5\">\n";

    // верхняя строка
    echo "\t<tr>\n";
    echo "\t\t<td><font color=\"red\">+</font></td>\n";

    for ($j = 2; $j <= 10; $j++) {
        echo "\t\t<td><font color=\"$color\">$j</font></td>\n";
    }
    echo "\t</tr>\n";

    // основная таблица
    for ($i = 2; $i <= 10; $i++) {
        echo "\t<tr>\n";

        // левый столбец
        echo "\t\t<td><font color=\"$color\">$i</font></td>\n";

        for ($j = 2; $j <= 10; $j++) {
            echo "\t\t<td>" . ($i + $j) . "</td>\n";
        }

        echo "\t</tr>\n";
    }

    echo "</table>\n";
?>

</body>
</html>
