<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
<h1>THIS IS THE CONTENT OF THE HOME PAGE</h1>
<form action="home.php" method="post">
    <input type="submit" value="logout" name="logout">
</form>    
</body>
</html>

<?php

if(isset($_POST["logout"])){
    session_destroy();
    header("Location: index.php");
}

?>