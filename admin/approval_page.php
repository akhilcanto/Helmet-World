<?php

include('../conn.php');
if (isset($_POST['approve'])) 
    {
       $user_id=$_POST['id'];
        $sql="UPDATE vendor SET status='approved' WHERE id=$user_id";
        $result=mysqli_query($conn,$sql);
        if($result)
        {
            echo '<script>alert("Vendor SUCCESFULLY approved")
                 window.location.href = "approve_vendor.php"
                </script>';
        }
        else
        {
            echo '<script>alert("Vendor Not approved")
                 window.location.href = "approve_vendor.php"
                </script>';
        }
    }
if (isset($_POST['product'])) 
    {
       $product_id=$_POST['product_id'];
        $sql="UPDATE products SET status='approved' WHERE product_id=$product_id";
        $result=mysqli_query($conn,$sql);
        if($result)
        {
            echo '<script>alert("Product SUCCESFULLY approved")
                 window.location.href = "approve_product.php"
                </script>';
        }
        else 
        {
            echo '<script>alert("Product Not approved")
                 window.location.href = "approve_product.php"
                </script>';
        }
    }    
?>