<?php
    include("../conn.php");
    session_start();

    if (isset($_POST['submit'])) 
     {
        $username = mysqli_real_escape_string($conn, $_POST['uname']);       
        $password = mysqli_real_escape_string($conn, $_POST['pass']);

        
        
        $sql = "Select * from admin_table where admin_username='$username'";
        $result = mysqli_query($conn, $sql);        
        $count_user = mysqli_num_rows($result);  

        $sql = "Select * from admin_table where password='$password' and admin_username='$username' ";
        $result = mysqli_query($conn, $sql);        
        $count_pass = mysqli_num_rows($result);  
        
        if($count_pass>=1)
        {  
            
            $_SESSION['admin_name']=$username;

            header("Location: index.php");
            exit;
              
        }  
        else
        {  
            if($count_user==1)
            {
                echo  '<script>
                window.location.href = "admin_login.php";
                alert("Check password!!")
                </script>';
           }
            else
            {
                echo  '<script>
                window.location.href = "admin_login.php";
                alert("Check Username & Password !!")
                </script>';
            }
        } 
    }    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login</title>
    <style>
        body
{
    background-color: rgba(41, 29, 29, 0.327);
    background-image: url('../photos/img5.jpg');
    background-repeat: no-repeat;
    background-position: center;
    background-attachment: fixed;
    background-size:cover;
}
#divf
{
    background-color: #ffffffe8;
    width: 300px;
    border-radius: 25px;
    margin: 100px auto;
    padding: 2rem;
    box-shadow: 10px 10px 10px rgba(24, 16, 16, 0.1); 
}

#divf form a
{
  font-size: 19px;
  color:  #385898;
  text-decoration: none;
  margin-left: 70px;
}
h1
{
    font-weight: bold;
    text-align: center;
    color: rgb(31, 87, 45);
}
input {
    width: 94%;
    padding: 0.5rem;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-top: 1rem;
}
label {
    display:block;
    margin-top: 2rem;
    font-weight: bold;
}

#butt 
{
    width: 100%;
    padding: 0.75rem;
    margin-top: 2rem;
    margin-bottom: 1rem;
    background-color: rgb(31, 87, 45);
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 20px;
    cursor: pointer;
}

    </style>
</head>
<body>
<div id="divf">
        <h1>Admin Login</h1>
        <form action="admin_login.php" method="post">
         
            <label for="username">Username</label>
            <input type="text" id="username" name="uname" placeholder="User Name" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="pass" placeholder="Password" required>
            <input type="submit" value="Submit" name="submit" id="butt">
            <hr>
            <a href="../loginPage.php">Want to login as User ?</a>
            <p id="error-message"></p>
        </form>    
    </div>
</body>
</html>