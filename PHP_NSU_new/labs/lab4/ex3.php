<html>
<head>
    <meta charset="UTF-8">
    <title>Содержимое notebook</title>
</head>
<body>

<h3>Записи таблицы notebook</h3>

<?php

include("ex_open_conn.inc");

$res = mysqli_query($conn, "SELECT * FROM notebook");

echo "<table border='1' cellpadding='5'>";
echo "<tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Город</th>
        <th>Адрес</th>
        <th>Дата рождения</th>
        <th>E-mail</th>
      </tr>";

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['city']}</td>";
    echo "<td>{$row['address']}</td>";
    echo "<td>{$row['birthday']}</td>";
    echo "<td>{$row['mail']}</td>";
    echo "</tr>";
}

echo "</table>";

include("ex_close_conn.inc");
?>

<p><a href="ex2.php">Форма добавления записи</a></p>
<p><a href="ex4.php">Редактирование записей</a></p>

</body>
</html>
