<?php
    session_start();

     if($_SESSION['name']==NULL)
     {
        echo  '<script>
        window.location.href = "loginPage.php";
        alert("Login 1st!!")
        </script>';
    }
    
    include('conn.php');
    include('functions/common_function.php');
  
    $s=$_SESSION['name'];
    global $s;
    // if (isset($_POST['submit']))
    // {
       
        // $product_id=$_GET['product_id'];
    //     // $name=$_POST['name'];
    //     // $address1 =$_POST['address1'];
    //     // $address2 =$_POST['address2'];
    //     // $address3 =$_POST['address1'];
    //     // $pincode =$_POST['pincode'];
    //     // $d_ph =$_POST['d_ph'];
    //     // $product_size=$_POST['product_size'];
    //     // $order_quantity=$_POST['order_quantity'];
        
    //     $sql="SELECT quantity FROM `products` WHERE product_id= $product_id";
    //     $result_query=mysqli_query($conn,$sql);
    //     $row = mysqli_fetch_array($result_query, MYSQLI_ASSOC);
    //     $r=$row['quantity'];
    //     if($order_quantity<=$r)
    //     {
    //         // $reduce="UPDATE products SET quantity=quantity-$order_quantity WHERE product_id= $product_id"; 
    //         // $result_reduce=mysqli_query($conn,$reduce);
    //         // $insert="INSERT INTO `order_details` (product_id,product_size,user_name,name,house_no,area,town,pincode,mobile_no,date,order_quantity) VALUES ('$product_id','$product_size','$s','$name','$address1','$address2','$address3','$pincode','$d_ph',NOW(),'$order_quantity')"; 
    //         //     $result_query=mysqli_query($conn,$insert);
    //         //     if($result_query)
    //         //     {
    //                 header("Location: payment.php");
    //                     exit;
    //             // }
    //             // else
    //             // {
    //             //     echo  '<script>
    //             //             window.location.href = "home.php";
    //             //             alert("Order not placed try again.");
    //             //         </script>';
    //             // }
    //     }
    //     else
    //     {
    //         echo  '<script>
    //         window.location.href = "home.php";
    //         alert("We do not have $order_quantity for this product right now.");
    //         </script>';
    //     }
    // } 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Details</title>
    <link rel="stylesheet" href="./css/delivery1.css">
    <style>

    </style>
</head>
<body>
   <?php
    $product_id=$_GET['product_id'];
   ?>
    <h1>Delivery Details</h1><hr>
    <div class="p">
    <h4>Product</h4>
    <?php
            
                 if(isset($_GET['product_id']))
                 {
                     if(!isset($_GET['category']))
                     {
                      if(!isset($_GET['brand']))
                      {    
                         $product_id=$_GET['product_id'];
                         // random akan
                         $select_query="Select * from `products` where product_id=$product_id";
                         $result_query=mysqli_query($conn,$select_query);
                         // $row=mysqli_fetch_assoc($result_query);
                         // echo $row['product_title'];
                          while($row=mysqli_fetch_assoc($result_query))
                         {   
                             $product_id=$row['product_id'];   
                             $product_title=$row['product_title'];    
                             $product_description=$row['product_description'];    
                             $category_id=$row['category_id'];    
                             $brand_id=$row['brand_id'];    
                             $product_image=$row['product_image'];    
                             $product_price=$row['product_price'];  
                             global  $product_price;
                             $type=$row['type'];
                            //  global $product_price;
                             echo "  <div class='col-md-4 mb-2'> 
                                         <div class='card'>
                                             <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                             <div class='card-body'>
                                                 <h5 class='card-title'>$product_title</h5>
                                              
                                                 <h5 class='card-title'>Price $product_price</h5><br>
                                             </div>
                                         </div>
                                     </div>    ";
                         }
                      }   
                     }
                 }
            
    
                //  echo "$username";
        ?>
             
</div>

<div class="f">
    <form action="payment.php" method="post">
                <label for="name">Name</label><br>
                <input type="text" id="name" name="name" placeholder="Name" required>
               
                <label for="address1">Flat, House no, Building, Company, Apartment</label><br>
                <input type="text" id="address1" name="address1" placeholder="Flat, House no, Building, Company, Apartment" required>
               
                <label for="address2">Area, Street, Sector, Village</label><br>
                <input type="text" id="address2" name="address2" placeholder="Area, Street, Sector, Village" required>
               
                <label for="address3">Town/City</label><br>
                <input type="text" id="address3" name="address3" placeholder="Town/City" required>
               
                <label for="pincode">Pincode</label><br>
                <input type="number" id="pincode" name="pincode"placeholder="Pincode" required>
               
                <label for="d_ph">Mobile number</label><br>
                <input class="p-2" type="tel" name="d_ph" id="d_ph" placeholder="Enter Phone Number" maxlength="10"  onkeypress="return onlyNumberKey(event)" autocomplete="off" required>

                <label for="order_quantity">Quantity</label><br>
                <input type="number" id="order_quantity" name="order_quantity" placeholder="order_quantity" required>
               <?php
               if($type=='helmets')
               {

               ?>
                    <!-- <label for="product_size">Select size of product</label><br> -->
                    <select name="product_size" id="product_size" class="" required>
                        <option value="">Select size of product</option>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                    </select>
                        <br>
                <?php
               }
                ?>     
                <input type="hidden" name="product_id" value="<?php echo $product_id ?>">
                <input type="hidden" name="product_price" value="<?php echo $product_price ?>">
                <input type="submit" id="butt" name="submit" value="Proceed to pay Rs <?php echo "$product_price"?>">
                <p id="error-message"></p>
    
            </form>
            <script>
    function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
</script>
</div>    
</body> 
</html>