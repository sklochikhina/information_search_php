<html>
<head>
    <title>Ассоциативный массив</title>
</head>
<body>

<?php
    $cust = array(
        'cnum' => 2001,
        'cname' => 'Hoffman',
        'city' => 'London',
        'snum' => 1001,
        'rating' => 100
    );

    echo "<b>Исходный массив:</b><br>";
    foreach ($cust as $key => $value) {
        echo $key . " => " . $value . "<br>";
    }
    echo "<br>";

    asort($cust);

    echo "<b>Сортировка по значениям:</b><br>";
    foreach ($cust as $key => $value) {
        echo $key . " => " . $value . "<br>";
    }
    echo "<br>";

    ksort($cust);

    echo "<b>Сортировка по ключам:</b><br>";
    foreach ($cust as $key => $value) {
        echo $key . " => " . $value . "<br>";
    }
    echo "<br>";

    sort($cust);

    echo "<b>Сортировка с помощью sort:</b><br>";
    foreach ($cust as $key => $value) {
        echo $key . " => " . $value . "<br>";
    }
    echo "<br>";
?>

</body>
</html>
