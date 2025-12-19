<html>
<head>
    <meta charset="UTF-8">
    <title>Расположение и текст</title>
</head>
<body>

<?php
    $align = "left";
    $valign = "top";

    if (isset($_GET["align"])) {
        $align = $_GET["align"];
    }

    if (isset($_GET["valign"])) {
        $valign = $_GET["valign"];
    }
?>

<br>

<?php
    if (!empty($_GET)) {
        echo "<table border=\"1\">";
        echo "<tr>";
        echo "<td width=\"100\" height=\"100\" align=\"$align\" valign=\"$valign\">";
        echo "Текст";
        echo "</td>";
        echo "</tr>";
        echo "</table>";
    }
?>

<form action="z4-2.php" method="get">

    <p><b>Выберите горизонтальное расположение:</b></p>
    <input type="radio" name="align" value="left" <?php if ($align == "left") echo "checked"; ?>> слева<br>
    <input type="radio" name="align" value="center" <?php if ($align == "center") echo "checked"; ?>> по центру<br>
    <input type="radio" name="align" value="right" <?php if ($align == "right") echo "checked"; ?>> справа<br>

    <p><b>Выберите вертикальное расположение:</b></p>
    <input type="checkbox" name="valign" value="top" <?php if ($valign == "top") echo "checked"; ?>> сверху<br>
    <input type="checkbox" name="valign" value="middle" <?php if ($valign == "middle") echo "checked"; ?>> посередине<br>
    <input type="checkbox" name="valign" value="bottom" <?php if ($valign == "bottom") echo "checked"; ?>> внизу<br>

    <br>
    <input type="submit" value="Выполнить">
</form>

</body>
</html>
