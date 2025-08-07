<?php

include('../conn.php');
$user_id=$_GET['id'];
$sql="DELETE from signup where id=$user_id";
$result=mysqli_query($conn,$sql);
if($result)
{
    echo '<script>alert("User SUCCESFULLY Deleted")
         window.location.href = "manage_user.php"
        </script>';
}
else
{
    echo '<script>alert("User NOT Deleted")
         window.location.href = "manage_user.php"
        </script>';
}

?>