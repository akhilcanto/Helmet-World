<?php
include("conn.php");
session_start();
// include("session.php"); 

if (isset($_POST['submit'])) 
     {
        $username = mysqli_real_escape_string($conn, $_POST['uname']);       
        $password = mysqli_real_escape_string($conn, $_POST['pass']);

        
        
        $sql = "Select * from signup where username='$username'";
        $result = mysqli_query($conn, $sql);        
        $count_user = mysqli_num_rows($result);  

        $sql = "Select * from signup where password='$password' and username='$username' ";
        $result = mysqli_query($conn, $sql);        
        $count_pass = mysqli_num_rows($result);  
        
        if($count_pass>=1)
        {  
            
            $_SESSION['name']=$username;

            header("Location: home.php");
            exit;
              
        }  
        else
        {  
            if($count_user==1)
            {
                echo  '<script>
                window.location.href = "LoginPage.php";
                alert("Check password!!")
                </script>';
           }
            else
            {
                echo  '<script>
                window.location.href = "loginPage.php";
                alert("Check Username & Password !!")
                </script>';
            }
        } 
    }    
    
?>