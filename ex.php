<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    session_start();
        echo"<ul><li>".$_SESSION["data"]["nom"]."</li><li>".$_SESSION["data"]["email"]."</li></ul>";
 
    ?>
</body>
</html>