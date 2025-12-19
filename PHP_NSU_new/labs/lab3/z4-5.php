<?php
// проверка, передан ли параметр site
if (isset($_GET['site'])) {
    $site = $_GET['site'];
    header("Location: $site");
    exit;
}
?>

<html>
<head>
    <title>Поисковые системы</title>
</head>
<body>

<form method="get" action="z4-5.php">
    <p>Выберите поисковую систему:</p>

    <select name="site">
        <?php
        $list_sites = array(
            "https://www.yandex.ru",
            "https://www.rambler.ru",
            "https://www.google.com",
            "https://www.bing.com",
        );

        $i = 0;
        $count = count($list_sites);

        while ($i < $count) {
            echo "<option value=\"$list_sites[$i]\">$list_sites[$i]</option>\n";
            $i++;
        }
        ?>
    </select>
    <input type="submit" value="Перейти">

</form>

</body>
</html>
