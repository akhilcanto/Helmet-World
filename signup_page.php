<?php
    include("conn.php");
    include("sign.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link rel="stylesheet" href="../css/signupPage1.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">

</head>
<body>

    <div id="divf">
        <h1>SIGN UP</h1>
        <form action="sign.php" method="post">
            <label for="uname">Username</label><br>
            <input type="text" id="uname" name="uname" placeholder="Username" required>
            <label for="mail">Email</label><br>
            <input type="email" id="mail" name="mail" placeholder="Email" required>
            <label for="pass">Password</label><br>
            <input type="password" id="pass" name="pass" placeholder="Password" required>
            <label for="cpass">Retype Password</label><br>
            <input type="password" id="cpass" name="cpass"placeholder="Retype Password" required>
            <input type="submit" id="butt" name="submit" value="Signup">
            <p id="error-message"></p>
            <hr>
            <a href="loginPage.php">Login ?</a>
        </form>
    </div>
    <div id="helll">Helmet World ...!</div>
    
</body>
</html>