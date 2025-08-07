<?php
    include('conn.php');
    session_start();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <style>
        *{
            text-align:center;
    margin: 0;
    padding: 0;

}
    .card-img-top
    {
        width: 90%;
        height: 100px;
    }
    ul{
    float: left;
    display: flex;
    justify-content: center;
    align-items: center;
}

ul li{
    list-style: none;
    margin-left: 62px;
    margin-top: 27px;
    font-size: 14px;

}

ul li a{
    text-decoration: none;
    color: black;
    font-family: Arial;
    font-weight: bold;
    transition: 0.4s ease-in-out;

}

.content-table{
   border-collapse: collapse;
    
    font-size: 1.2em;
    /* min-width: 400px; */
    border-radius: 5px 5px 0 0;
    overflow: hidden;
    box-shadow:0 0  20px rgba(0,0,0,0.15);
    margin-left : 10px ;
    margin-top: 25px;
    width: 99%;
    height: 300px;
}
.content-table thead tr{
    background-color: black;
    color: white;
    text-align: left;
}

.content-table th,
.content-table td{
    padding: 12px 15px;
}

.content-table tbody tr{
    border-bottom: 1px solid #dddddd;
}
/* .content-table tbody tr:last-of-type{
    border-bottom: 20px solid orange;
} */

.content-table thead .active-row{
    font-weight:  bold;
    color: orange;
}
nav{
    width: 100%;
    height: 75px;
    background-color:#000000e2;
    color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0px 10px;
    /* position: fixed; */
    top: 0;
    z-index: 1;
    text-decoration: none;
    /* margin: 0 1rem; */
}

nav a:hover {
    text-decoration: underline; 
}

.logo
{
    font-size: 25px;
    font-weight: bold;
}


.menu
{
    width: 65%;
    display: flex;
    justify-content: right;
    list-style: none;
    margin-right:50px
}
.menu li
{
    margin-top: 15px;
    margin-left: 30px;
}
.menu li a
{
    font-size: 19px;
    color: #fff;
    text-decoration: none;
    transition: 0.3s ease;
}
.menu li a:hover
{
    color: #d40707;

}
h1
{
    text-align: center;
    color: #000000;
    font-weight: bold;
    font-size: 60px;
} 
.but
{
    padding: 5px 10px;

}
    </style>
</head>
<?php
    $query="SELECT * FROM order_details ORDER BY order_id ASC";    
    $queryy=mysqli_query($conn,$query);
    $num=mysqli_num_rows($queryy);
    $s= $_SESSION['name'];
    global $s;
  ?>
  <div class="">
    <nav>
      <div class="logo">Helmet World</div>
        <ul class="menu">   
          <li><a href="">Welcome<?php echo "  $s"?> </a></li>
          <li><a href="home.php">Home</a></li>
          <li><a href="display_all.php">Products</a</li>
          <li><a href="#footer">Contact</a></li>
          <li><a href="user_order.php">Orders</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
  </div>
<div>
                <div>
                    <h1>Orders</h1>
                    <table class="content-table">
                <thead>
                    <tr>
                        <th>Order ID</th> 
                        <th>Product Title</th>
                        <th>product Image </th> 
                        <th>Product Price</th> 
                        <th>Time of Purchase</th>
                        <th>Helmet Size</th>
                        <th>Quantity Purchase</th>
                        <th>Total Price</th>
                        <th>Delivery Address</th>
                        <!-- <th>Delete Vendors</th> -->


                    </tr>
                </thead>
                <tbody>
                <?php
                
                
                while($res=mysqli_fetch_array($queryy))
                {
                    $status=$res['user_name'];
                    if($s==$status)
                    {
                        $p_id=$res['product_id'];
                        $query1="SELECT * FROM products Where product_id=$p_id";    
                        $query2=mysqli_query($conn,$query1);
                        while($row=mysqli_fetch_array($query2))
                        {
                            $product_image=$row['product_image'];  
                            $product_price=$row['product_price'];
                            break;
                        }  
  

                ?>
                    <tr  class="active-row">
                        <td><?php echo $res['order_id'];?></php></td>
                        <td><?php echo $row['product_title'];?></php></td>
                        <td><?php echo "<img src='/admin/product_images/$product_image' class='card-img-top' alt=' ERORR'>";?></php></td>
                        <td><?php echo $row['product_price'];?></php></td>
                        <td><?php echo $res['date'];?></php></td>
                        <td><?php echo $res['product_size'];?></php></td>
                        <td><?php echo $res['order_quantity'];?></php></td>
                        <td><?php echo $res['total_price'];?></php></td>
                        <td><?php echo $res['name']."<br>".$res['house_no']."<br>".$res['area']."<br>".$res['town']."<br>".$res['pincode'];?></php></td>

                    </tr>
               <?php 
                    }
                }
                ?>
                </tbody>
                </table>
                </div>
            </div>

<body>
    
</body>
</html>