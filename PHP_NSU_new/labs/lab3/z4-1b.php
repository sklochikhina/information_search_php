<html>
<head>>
    <title>Текст</title>
</head>
<body>

<?php
    $align = $_GET["align"];

    // если флажок не выбран, задаём значение по умолчанию
    if (isset($_GET["valign"])) {
        $valign = $_GET["valign"];
    } else {
        $valign = "middle";
    }

    echo "<table border=\"1\">";
    echo "<tr>";
    echo "<td width=\"100\" height=\"100\" align=\"$align\" valign=\"$valign\">";
    echo "Текст";
    echo "</td>";
    echo "</tr>";
    echo "</table>";
?>

<br>
<a href="z4-1a.htm">Назад</a>

</body>
</html>
<?php
