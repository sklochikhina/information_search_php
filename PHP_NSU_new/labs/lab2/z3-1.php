<html>
<head>
    <title>Таблица Пифагора</title>
</head>
<body>

<?php
    $diagColor = "#96afd6";   // цвет диагонали

    echo "<table border=\"1\" cellpadding=\"5\">\n";

    $i = 1;
    while ($i <= 10) {
        echo "\t<tr>\n";

        $j = 1;
        while ($j <= 10) {
            if ($i == $j) {
                echo "\t\t<td bgcolor=\"$diagColor\">";
            } else {
                echo "\t\t<td>";
            }

            echo $i * $j;
            echo "</td>\n";

            $j++;
        }

        echo "\t</tr>\n";
        $i++;
    }

    echo "</table>\n";
?>

</body>
</html>
