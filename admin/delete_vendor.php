<?php

include('../conn.php');
$user_id=$_GET['id'];
$sql="DELETE from vendor where id=$user_id";
$result=mysqli_query($conn,$sql);
if($result)
{
    echo '<script>alert("Vendor SUCCESFULLY Deleted")
         window.location.href = "manage_vendor.php"
        </script>';
}
else
{
    echo '<script>alert("User NOT Deleted")
         window.location.href = "manage_vendor.php"
        </script>';
}

?>