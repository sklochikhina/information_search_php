<html>
<head>
    <meta charset="UTF-8">
    <title>Заполнение notebook</title>
</head>
<body>

<h3>Записная книжка</h3>

<form method="post">
    Введите фамилию и имя [*]: <input type="text" name="name"><br><br>
    Введите город: <input type="text" name="city"><br><br>
    Введите адрес: <input type="text" name="address"><br><br>
    Введите дату рождения в формате ГГГГ-ММ-ДД: <input type="date" name="birthday"><br><br>
    Введите e-mail [*]: <input type="text" name="mail"><br><br>

    <input type="submit" value="Записать!">
</form>

<hr>

<?php

include("ex_open_conn.inc");

if (!empty($_POST['name']) && !empty($_POST['mail'])) {

    $name     = $_POST['name'];
    $city     = $_POST['city'];
    $address  = $_POST['address'];
    $birthday = $_POST['birthday'];
    $mail     = $_POST['mail'];

    $sql = "
        INSERT INTO notebook (name, city, address, birthday, mail)
        VALUES ('$name', '$city', '$address', '$birthday', '$mail')
    ";

    if (mysqli_query($conn, $sql)) {
        echo "Запись успешно добавлена";
    } else {
        echo "Ошибка при добавлении записи: " . mysqli_error($conn);
    }

} else {
    echo "Поля <b>Имя</b> и <b>E-mail</b> обязательны для заполнения";
}

include("ex_close_conn.inc");
?>

<p><a href="ex3.php">Просмотреть записи</a></p>

</body>
</html>
