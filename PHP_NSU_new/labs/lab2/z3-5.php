<html>
<head>
    <title>Массивы</title>
</head>
<body>

<?php
    $treug = array();
    for ($n = 1; $n <= 10; $n++) {
        $treug[] = $n * ($n + 1) / 2;
    }

    echo "Треугольные числа:<br>";
    echo implode("&nbsp;&nbsp;", $treug);
    echo "<br><br>";

    $kvd = array();
    for ($n = 1; $n <= 10; $n++) {
        $kvd[] = $n * $n;
    }

    echo "Квадраты чисел:<br>";
    echo implode("&nbsp;&nbsp;", $kvd);
    echo "<br><br>";

    $rez = array_merge($treug, $kvd);

    echo "Объединённый массив:<br>";
    echo implode("&nbsp;&nbsp;", $rez);
    echo "<br><br>";

    sort($rez);

    echo "Отсортированный массив:<br>";
    echo implode("&nbsp;&nbsp;", $rez);
    echo "<br><br>";

    array_shift($rez);

    echo "Массив с удалённым первым элементом:<br>";
    echo implode("&nbsp;&nbsp;", $rez);
    echo "<br><br>";

    $rez1 = array_unique($rez);

    echo "Массив с уникальными элементами:<br>";
    echo implode("&nbsp;&nbsp;", $rez1);
    echo "<br><br>";
?>

</body>
</html>
