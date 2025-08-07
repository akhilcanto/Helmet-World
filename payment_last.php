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
    if (isset($_POST['submit']))
    {
        
        $product_id=$_POST['product_id'];
        $name=$_POST['name'];
        $address1 =$_POST['address1'];
        $address2 =$_POST['address2'];
        $address3 =$_POST['address1'];
        $pincode =$_POST['pincode'];
        $d_ph =$_POST['d_ph'];
        $product_size=$_POST['product_size'];
        $order_quantity=$_POST['order_quantity'];
        $total_price=$_POST['total_price'];

        $sql="SELECT quantity FROM `products` WHERE product_id= $product_id";
        $result_query=mysqli_query($conn,$sql);
        $row = mysqli_fetch_array($result_query, MYSQLI_ASSOC);
        $r=$row['quantity'];
        if($order_quantity<=$r)
        {
            $payment=$_POST['payment'];
    
            if($payment=='cash')
            {
                $reduce="UPDATE products SET quantity=quantity-$order_quantity WHERE product_id= $product_id"; 
                $result_reduce=mysqli_query($conn,$reduce);
                $insert="INSERT INTO `order_details` (product_id,product_size,order_quantity,total_price,user_name,name,house_no,area,town,pincode,mobile_no,date) VALUES ('$product_id','$product_size','$order_quantity','$total_price','$s','$name','$address1','$address2','$address3','$pincode','$d_ph',NOW())"; 
                $result_query=mysqli_query($conn,$insert);
                if($result_query)
                {
                    echo  '<script>
                            window.location.href = "user_order.php";
                            alert("Successfully placed order.\n Redirecting to your orders");
                            </script>';
                }
                else
                {
                    echo  '<script>
                            window.location.href = "home.php";
                            alert("Order not placed try again.");
                            </script>';
                }        
            }
            else
            {
            
            ?>
                <!DOCTYPE html>
                <html lang="en">
                <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Document</title>
                <link rel="stylesheet" href="card_payment.css">
                </head>
                <body>
                    <h1>Card Information</h1>
                    <div class="form">
                        <form action="payment_last.php" method="post">
                            <label for="card_no">Card Number</label>
                            <input type="number" id="card_no" class="i1" placeholder="1234-5678-1234-5678" required><br>

                            <div class="i2">
                                <label for="exp_date">EXP Date</label><br>
                                <input type="month" id="exp_date" required>
                            </div>

                            <div class="i3">
                                <label for="CVV">CVV</label>
                                <input type="text" class="CVV" id="CVV" placeholder="123" required>
                            </div>
                            <input type="hidden" name="product_id" value="<?php echo $product_id ?>">
                            <input type="hidden" name="product_size" value="<?php echo $product_size ?>">
                            <input type="hidden" name="order_quantity" value="<?php echo $order_quantity ?>">
                            <input type="hidden" name="name" value="<?php echo $name ?>">
                            <input type="hidden" name="address1" value="<?php echo $address1 ?>">
                            <input type="hidden" name="address2" value="<?php echo $address2 ?>">
                            <input type="hidden" name="address3" value="<?php echo $address3 ?>">
                            <input type="hidden" name="pincode" value="<?php echo $pincode ?>">
                            <input type="hidden" name="d_ph" value="<?php echo $d_ph ?>">
                            <button name="card" type="submit" class="but p-1" name="product" >PAY</button>                            

                        </form>
        
                    </div>
    
                </body>
            </html>           
            
            <?php 
            }
        }
        else
        {
            echo  '<script>
            window.location.href = "home.php";
            alert("We do not have the quantity you have given for this product right now.\n Sorry for the inconvenience");
            </script>';
        }
        
    }
    if(isset($_POST['card']))
    {
        $product_id=$_POST['product_id'];
        $name=$_POST['name'];
        $address1 =$_POST['address1'];
        $address2 =$_POST['address2'];
        $address3 =$_POST['address1'];
        $pincode =$_POST['pincode'];
        $d_ph =$_POST['d_ph'];
        $product_size=$_POST['product_size'];
        $order_quantity=$_POST['order_quantity'];
        
        $reduce="UPDATE products SET quantity=quantity-$order_quantity WHERE product_id= $product_id"; 
                $result_reduce=mysqli_query($conn,$reduce);
                $insert="INSERT INTO `order_details` (product_id,product_size,user_name,name,house_no,area,town,pincode,mobile_no,date,order_quantity) VALUES ('$product_id','$product_size','$s','$name','$address1','$address2','$address3','$pincode','$d_ph',NOW(),'$order_quantity')"; 
                $result_query=mysqli_query($conn,$insert);
                if($result_query)
                {
                    echo  '<script>
                            window.location.href = "user_order.php";
                            alert("Successfully placed order.\n Redirecting to your orders");
                            </script>';
                }
                else
                {
                    echo  '<script>
                            window.location.href = "home.php";
                            alert("Order not placed try again.");
                            </script>';
                }      
    }

   ?>