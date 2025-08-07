<?php
    include("../conn.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/a222bb7d6d.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
        *
        {
            text-align:center;
            margin: 0;
            padding: 0;
        }
        .card-img-top
        {
            width: 90%;
            height: 100px;
        }
        ul
        {
            float: left;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        ul li
        {
            list-style: none;
            margin-left: 62px;
            margin-top: 27px;
            font-size: 14px;

        }
        ul li a
        {
            text-decoration: none;
            color: black;
            font-family: Arial;
            font-weight: bold;
            transition: 0.4s ease-in-out;

        }
        .content-table
        {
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
        .content-table thead tr
        {
            background-color: black;
            color: white;
            text-align: left;
        }
        .content-table th,.content-table td
        {
            padding: 12px 15px;
        }

        .content-table tbody tr
        {
            border-bottom: 1px solid #dddddd;
        }
        /* .content-table tbody tr:last-of-type
        {
            border-bottom: 20px solid orange;
        } */

        .content-table thead .active-row
        {
            font-weight:  bold;
            color: orange;
        }
        nav
        {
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
        .menu
        {
            width: 65%;
            display: flex;
            justify-content: right;
            list-style: none;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">Helmet World</div>
            <!-- <ul class="menu">   
                <li><a href="index.php">Admin Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul> -->
        <div class="search1">
        </div>
    </nav>
    <br>
    <h1>Check if similar product exist with us</h1><br>
    <form action="" method="post">
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="product_title" class="form-label">Product Title</label>
            <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Product Title" autocomplete="off" required>
        </div>
        <div class="form-outline mb-4 w-50 m-auto">
            <input type="submit" name="check_product" class="btn btn-info mb-3 px-3" value="Check for same product">
        </div>
    </form>
    <?php
    if(isset($_POST['check_product'])) 
    {
        $product_title=$_POST['product_title'];
        $query="SELECT * FROM products ORDER BY product_id ASC";    
        $queryy=mysqli_query($conn,$query);
        $num=mysqli_num_rows($queryy);

   

        while($res=mysqli_fetch_array($queryy))
        {
            $s=$res['product_title'];
            if(strcmp("$product_title"," $s"))
            {
                $p_id=$res['product_id'];
                echo "$p_id";
            }   
            
       
    }
}
    ?>


    
</body>
</html>