<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        html{
            background-color: grey;
        }
    </style>
</head>
<body>
    <form action="process.php" method="post">
        <label for="name">Name:<label>
        <input type="text" id="name" name="name">
        
        <br><br>

        <label for="role">Role:<label>
        <input type="text" id="role" name="role">   

        <br><br>

        <label for="salary">Salary:<label>
        <input type="text" id="salary" name="salary">
        
        <br><br>

        <label for="sector">Sector:<label>
        <input type="text" id="sector" name="sector">
        
        <br><br>

        <button type="submit">Send</button>
    </form>
</body>
</html>
<?php

echo "Hello, World!";
 ?>