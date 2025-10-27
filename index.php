<?php

$mySQLconnect = new mysqli("localhost", "root", "", "crud1");

if ($mySQLconnect->connect_error) {
    echo "Wystąpił bład i nie udalo się połaczyć z bazą danych: " .$mySQLconnect->connect_error;
}else{
    echo "Połączono dobrze </br>";

    $sql = 'SELECT * FROM users';
    $result = $mySQLconnect->query($sql);  
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <?php
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo 
                '<div class="user-card">' . 
                    '<img src="' .$row['avatar'] . '">' .
                    '<span>' .$row['name'] . '</span>' . $row
                    ['lastname'] . '</span>' . '</div>';
            }
        }
        ?>
</body>
</html>
