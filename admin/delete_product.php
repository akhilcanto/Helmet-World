<?php

include('../conn.php');
$product_id=$_GET['product_id'];
$sql="DELETE from products where product_id=$product_id";
$result=mysqli_query($conn,$sql);

echo '<script>alert("Product SUCCESFULLY")
         window.location.href = "manage_product.php"
        </script>';
        if($result)
        {
                echo '<script>alert("Product SUCCESFULLY Deleted")
                window.location.href = "manage_product.php"
               </script>';
        }
        else
        {
                echo '<script>alert("Product Not Deleted")
                window.location.href = "manage_product.php"
               </script>';
        }        
?>