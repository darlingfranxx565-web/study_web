<?php

if(isset($_GET ["name"])) {
    $name = $_GET["name"];
    $country = $_GET["country"];
    $age = $_GET["age"];

    echo "<h4> Your name $name, Your $age years old and Your $country </h4>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM GET</title>
</head>
<body>
    <form>
        <input type="text" name="name" placeholder="enter your name">
        <br>
        <br>
        <input type="country" name="country" placeholder="enter your country">
        <br>
        <br>
        <input type="age" name="age" placeholder="enter your age">
        <br>
        <br>
        <button type="SUBMIT">SUBMIT</button>
    </form>
</body>
</html>