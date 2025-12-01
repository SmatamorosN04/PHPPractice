<?php

if(isset($_POST['username']) && isset($_POST['age'])&& $city($_POST['city'])){
    $name = $_POST['username'];
    $age = $_POST['age'];
    $city = $_POST['city'];
    echo "Bienvenido [$name] COMO QUE tienes [$age] y eres de [$city]";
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
    <form method="POST">
    <input type="text" name="username">
    <input type="number" name="age">
    <input type="text" name="city">
    <input type="submit" value="send">
</form>

</body>
</html>