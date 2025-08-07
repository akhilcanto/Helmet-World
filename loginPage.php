<?php
    include("conn.php");
    include("login.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../css/loginPage.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
</head>
<body>
    
    <div id="divf">
        <h1>Login</h1>
        <form action="login.php" method="post">
         
            <label for="username">Username</label>
            <input type="text" id="username" name="uname" placeholder="User Name" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="pass" placeholder="Password" required>
            <input type="submit" value="Submit" name="submit" id="butt">
            <hr>
            <a href="signup_page.php">Create new account ?</a><br><br>  
            <a href="./vendor/vendorPage.php">Want be our partner ?</a><br><br> 
            <a href="./admin/admin_login.php">Login as Admin</a>
            <p id="error-message"></p>
        </form>    
    </div>
    <div>
        <h1 id="hel">Helmet</h1>
        <h1 id="hell">World</h1>
    </div>
</body>
</html>

