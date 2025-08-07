<?php
include("../conn.php");
session_start();

if (isset($_POST['submit_signup'])) 
{   
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);
    $shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);    

    
    
    $sql = "Select * from vendor where email='$email'";
    $result = mysqli_query($conn, $sql);        
    $count_email= mysqli_num_rows($result);  

    $sql = "Select * from vendor where shop_name='$shop_name'";
    $result = mysqli_query($conn, $sql);        
    $count_shop = mysqli_num_rows($result);  
    
    if($count_email == 0 && $count_shop==0)
    {  
      
        if($password == $cpassword) {

            // $hash = password_hash($password, PASSWORD_DEFAULT);
                $hash =$password;
            // Password Hashing is used here. 
            $sql = "INSERT INTO vendor(email, password, shop_name, status) VALUES('$email','$hash','$shop_name','pending')";
    
            $result = mysqli_query($conn, $sql);
    
            if ($result) 
            {
                echo  '<script>
                alert("Request send to Admin")
                window.location.href = "vendorPage.php";
            </script>';
            }
        } 
        else { 
            echo  '<script>
                    alert("Passwords do not match")
                    window.location.href = "vendorPage.php";
                </script>';
        }      
    }  
    else{  
        if($count_email>0){
            echo  '<script>
                    window.location.href = "vendorPage.php";
                    alert("email already exists!!")
                </script>';
        }
        if($count_shop>0){
            echo  '<script>
                    window.location.href = "vendorPage.php";
                    alert("Shop name already exists!!")
                </script>';
        }
    }     
}




if (isset($_POST['submit_login'])) 
     {
        $email = mysqli_real_escape_string($conn, $_POST['email']);       
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $sql = "Select * from vendor where email='$email' and password='$password'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);

        $status=$row['status'];
        $shop_name=$row['shop_name'];
        
        $sql = "Select * from vendor where email='$email'";
        $result = mysqli_query($conn, $sql);        
        $count_email = mysqli_num_rows($result);  

        $sql = "Select * from vendor where password='$password' and email='$email'";
        $result = mysqli_query($conn, $sql);        
        $count_pass = mysqli_num_rows($result); 

    
        
        if($count_pass>=1)
        {  
            if($status=="approved")
            {
                $_SESSION['vendor_name']=$shop_name;
                header("Location: v_index.php");
                exit;
            }
            else
            {
                echo  '<script>
                window.location.href = "vendorPage.php";
                alert("pending for Admin Approval ")
                </script>';
            }
              
        }  
        else
        {  
            if($count_email==1)
            {
                echo  '<script>
                window.location.href = "vendorPage.php";
                alert("Check password!!")
                </script>';
           }
            else
            {
                echo  '<script>
                window.location.href = "vendorPage.php";
                alert("Check Username & Password !!")
                </script>';
            }
        } 
    }    



    
?>