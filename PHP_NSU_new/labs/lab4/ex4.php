<html>
<head>
    <meta charset="UTF-8">
    <title>Редактирование записей notebook</title>
</head>
<body>

<h3>Редактирование записей</h3>

<?php

$rus_names = array(
    'name' => "Имя",
    'city' => "Город",
    'address' => "Адрес",
    'birthday' => "ДР",
    'mail' => "E-mail"
);

include("ex_open_conn.inc");

// если заданы id и field_name, обновляем запись
if (!empty($_POST['id']) && !empty($_POST['field_name'])) {
    $id = intval($_POST['id']);
    $field_name = $_POST['field_name'];
    $field_value = $_POST['field_value'];

    // безопасность: разрешенные поля для обновления
    $allowed_fields = ['name', 'city', 'address', 'birthday', 'mail'];
    if (in_array($field_name, $allowed_fields)) {
        $sql = "UPDATE notebook SET $field_name='$field_value' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            echo "<p>Запись обновлена успешно!</p>";
        } else {
            echo "<p>Ошибка обновления: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p>Неверное поле для обновления!</p>";
    }
}

// если задан id, выводим форму для редактирования этой записи
if (!empty($_POST['id'])) {
    $id = intval($_POST['id']);
    $res = mysqli_query($conn, "SELECT * FROM notebook WHERE id=$id");
    $a_row = mysqli_fetch_assoc($res);

    if ($a_row) {
        echo "<form method='post'>";
        echo "<p>Редактируем запись с ID = $id</p>";
        echo "<select name='field_name'>";
        // выпадающий список полей
        foreach ($a_row as $key => $val) {
            if ($key == 'id') continue; // id не редактируем
            echo "<option value='$key'>$rus_names[$key] (текущее: $val)</option>";
        }
        echo "</select>";
        echo " введите новое значение: <input type='text' name='field_value'>";
        echo "<input type='hidden' name='id' value='$id'>";
        echo "<br><br><input type='submit' value='Заменить'>";
        echo "</form>";
    } else {
        echo "<p>Запись с таким ID не найдена.</p>";
    }
} else {
    // вывод всех записей с радиокнопками
    $res = mysqli_query($conn, "SELECT * FROM notebook");
    if (mysqli_num_rows($res) > 0) {
        echo "<form method='post'>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Имя</th><th>Город</th><th>Адрес</th><th>День рождения</th><th>E-mail</th><th>Исправить</th></tr>";
        while ($a_row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            echo "<td>{$a_row['id']}</td>";
            echo "<td>{$a_row['name']}</td>";
            echo "<td>{$a_row['city']}</td>";
            echo "<td>{$a_row['address']}</td>";
            echo "<td>{$a_row['birthday']}</td>";
            echo "<td>{$a_row['mail']}</td>";
            echo "<td align='center'><input type='radio' name='id' value='{$a_row['id']}'></td>";
            echo "</tr>";
        }
        echo "</table><br>";
        echo "<input type='submit' value='Выбрать'>";
        echo "</form>";
    } else {
        echo "<p>Записей пока нет.</p>";
    }
}

include("ex_close_conn.inc");
?>

<p><a href="ex3.php">Просмотреть все записи</a></p>

</body>
</html>
