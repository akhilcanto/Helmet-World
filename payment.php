<?php
   include('conn.php');

    session_start();
    $s=$_SESSION['name'];
    global $s;

    if($_SESSION['name']==NULL)
    {
       echo  '<script>
       window.location.href = "loginPage.php";
       alert("Login 1st!!")
       </script>';
   }
   
//    include('conn.php');
//     if (isset($_POST['submit']))
//     {
//         echo  '<script>
//         window.location.href = "home.php";
//         alert("successfully placed a order \ncontinue shopping")
//         </script>';
//    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/delivery.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>

<style>
    img
    {
        width: 100%;
        
    }
    .input
    {
        margin: 40px 400px;
    }
    input,select
    {
        width: 500px;
        margin:10px;
        font-size:25px;
    }
    h1
    {
        font-size:50px;

    }
</style>
<body>
    <?php
     $product_id=$_POST['product_id'];
     $product_size=$_POST['product_size'];
     $order_quantity=$_POST['order_quantity'];
     $name=$_POST['name'];
     $address1 =$_POST['address1'];
     $address2 =$_POST['address2'];
     $address3 =$_POST['address3'];
     $pincode =$_POST['pincode'];
     $d_ph =$_POST['d_ph'];
     $Price=$_POST['product_price'];
     $total_price=$order_quantity* $Price;
    ?>
   <div class="container">
        <h1 class="text-center">Payment Option</h1>
        <div class="row d-flex justify-content-center align-item-center mt-5">
            <div class="col-md-6">
                <a href="https://www.paypal.com/in/home" target="_blank"><img src="./photos/payment.jpeg" alt=""></a>
            </div>
        </div>

            <div class="input">
                <!-- <a href=""><h2 class="text-center mt-5">Pay offline</h2></a> -->
                <form action="payment_last.php" method="post">
                    <select name="payment" id="" class="p-1">
                        <option value="">Select method of payment</option>
                        <option value="cash">Cash on Delevery</option>
                        <option value="card">Card</option> 
                    </select>
                    <input type="hidden" name="product_id" value="<?php echo $product_id ?>">
                    <input type="hidden" name="product_size" value="<?php echo $product_size ?>">
                    <input type="hidden" name="order_quantity" value="<?php echo $order_quantity ?>">
                    <input type="hidden" name="name" value="<?php echo $name ?>">
                    <input type="hidden" name="address1" value="<?php echo $address1 ?>">
                    <input type="hidden" name="address2" value="<?php echo $address2 ?>">
                    <input type="hidden" name="address3" value="<?php echo $address3 ?>">
                    <input type="hidden" name="pincode" value="<?php echo $pincode ?>">
                    <input type="hidden" name="d_ph" value="<?php echo $d_ph ?>">
                    <input type="hidden" name="total_price" value="<?php echo $total_price ?>">

                    <input type="submit" id="pay" name="submit" value="Pay total Rs <?php echo $total_price;?>">
                </from>
            </div>
   </div>

</body>
</html>