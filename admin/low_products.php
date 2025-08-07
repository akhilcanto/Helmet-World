<?php
    include('../conn.php');
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Low Products</title>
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
    background-color:#00000088;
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
    font-size: 25px;
    font-weight: bold;
}
.menu li a
{
    font-size: 19px;
    color: #fff;
    text-decoration: none;
    transition: 0.3s ease;
}
a
{
    font-size:19px;
}
.menu
{
    width: 65%;
    display: flex;
    justify-content: right;
    list-style: none;
    margin-right: 10px;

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
    $query="SELECT * FROM products ORDER BY product_id ASC";    
    $queryy=mysqli_query($conn,$query);
    $num=mysqli_num_rows($queryy);
?>
 <nav>
      <div class="logo">Helmet World</div>
        <ul class="menu">   
 
          <li><a href="index.php">Admin Dashboard</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="search1">
         
        </div>
    </nav>
<div>
                <div>
                    <h1>Stock Low Products</h1>
                    <table class="content-table">
                <thead>
                    <tr>
                        <th>Uploader</th>
                        <th>Product ID</th> 
                        <th>Product Title</th>
                        <th>Product Description</th>
                        <th>product Image </th> 
                        <th>Product Price</th> 
                        <th>Time of upload</th>
                        <th>Helmet / Accessory</th>
                        <th>Quantity</th>


                    </tr>
                </thead>
                <tbody>
                <?php
                
                
                while($res=mysqli_fetch_array($queryy))
                {
                    $quantity=$res['quantity'];
                    if($quantity<=5)
                    {
                        $product_image=$res['product_image'];    

                ?>
                    <tr  class="active-row">
                        <td><?php echo $res['uploader'];?></php></td>
                        <td><?php echo $res['product_id'];?></php></td>
                        <td><?php echo $res['product_title'];?></php></td>
                        <td><?php echo $res['product_description'];?></php></td>
                        <td><?php echo "<img src='/admin/product_images/$product_image' class='card-img-top' alt=' ERORR'>";?></php></td>
                        <td><?php echo $res['product_price'];?></php></td>
                        <td><?php echo $res['date'];?></php></td>
                        <td><?php echo $res['type'];?></php></td>
                        <td><?php echo $res['quantity'];?></php></td>
                        <td>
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