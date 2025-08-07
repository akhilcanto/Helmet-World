<?php
    include("../conn.php");
    include("vendor.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Page</title>
    <link rel="stylesheet" href="../css/vendorPage.css">
</head>
<body>
    <div >
        <nav>
            <div class="logo">Helmet World</div>
            <form action="" method="post">
             
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Email" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <input type="submit" value="Login" name="submit_login" id="butt1">
                <p id="error-message"></p>
            </form>    
        </nav>
    </div>
    <div id="reg">
        <h1>Register</h1>
        <form action="" method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter the password">
            <label for="cpassword">Password</label>
            <input type="password" id="cpassword" name="cpassword" placeholder="Re-Enter the password">
            <label for="shop_name">Shop Name</label>
            <input type="text" id="shop_name" name="shop_name" placeholder="Enter shop name">
            <input type="submit" value="Submit" name="submit_signup" id="butt"><br>
            <a href="../loginPage.php">Want to login as User ?</a>

            </form>
    </div>
    <div id="v"><h1>Be a part of Helmet World</h1></div>
</body>
</html>