<?php
    include('../conn.php');
    session_start();

    $vendor_s=$_SESSION['vendor_name'];
    global $vendor_s;
    // /name of submit
    if(isset($_POST['insert_product'])) 
    {
        $product_title=$_POST['product_title'];
        $description=$_POST['description'];
        $product_keywords=$_POST['product_keywords'];
        $product_categories=$_POST['product_categories'];
        $product_brands=$_POST['product_brands'];
        $product_price=$_POST['product_price'];
        $product_status="pending";
        $product_types=$_POST['types'];
        $product_quantity=$_POST['product_quantity'];

        $uploader=$vendor_s;



        // image
        $product_image=$_FILES['product_image']['name'];

        // image tmp name
        $temp_image=$_FILES['product_image']['tmp_name'];
        $move="../admin/product_images/".$product_image;
        // ?checking emptycondition
        if($product_title=='' or $description=='' or $product_keywords=='' or $product_categories=='' or $product_brands=='' or $product_price=='' or $product_image=='' or $product_types=='')
        {
            echo "<script>alert('Fill all fields')</script>";
        }
        else
        {
            move_uploaded_file($temp_image, $move);
            
            // insert query
            $insert_products="INSERT INTO `products` (product_title,product_description,product_keywords,category_id,brand_id,product_image,product_price,date,status,type,uploader,quantity) VALUES ('$product_title','$description','$product_keywords','$product_categories','$product_brands','$product_image','$product_price', NOW(),'$product_status','$product_types','$uploader', $product_quantity)"; 
            $result_query=mysqli_query($conn,$insert_products);
            if($result_query)
            {
                // echo "<script>alert('succefully inserted product')</script>";
                echo  '<script>
                window.location.href = "v_index.php";
                alert("succefully inserted product")
                </script>';
            }
            else
            {
                echo  '<script>
                window.location.href = "v_index.php";
                alert("Product not inserted ")
                </script>';
            }
        }

        

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/a222bb7d6d.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
        ul li a{
    text-decoration: none;
    color: black;
    font-family: Arial;
    font-weight: bold;
    transition: 0.4s ease-in-out;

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
/* a
{
    font-size:19px;
} */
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
<body class="bg-light">
    <?php
    if($_SESSION['vendor_name']!=NULL)
    {
    ?>    
        <nav>
             <div class="logo">Helmet World</div>
                <ul class="menu">   
                <!-- <li><a href="v_index.php">Home</a></li> -->
                <li><a href="vendor_logout.php">Logout</a></li>
                </ul>
                <div class="search1">
                </div>
        </nav>
        <div class="container mt-3">
            <h1 class="text-center">Insert Products</h1>
    
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-outline mb-4 w-50 m-auto">
                    <label for="product_title" class="form-label">Product Title</label>
                    <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Product Title" autocomplete="off" required>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <label for="description" class="form-label">Product Descreption</label>
                    <input type="text" name="description" id="description" class="form-control" placeholder="Product Descreption " autocomplete="off" required>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <label for="product_keywords" class="form-label">Product_keywords</label>
                    <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="Product_keywords" autocomplete="off" required>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <select name="product_categories" id="" class="form-select required">
                        <option value="">Select Categories</option>
                        <?php
                        $select_query="Select * from `categories`";
                        $result_query=mysqli_query($conn,$select_query);
                        while($row=mysqli_fetch_assoc($result_query))
                        {
                            $category_title=$row['category_title'];
                            $category_id=$row['category_id'];
                            echo "<option value='$category_id'>$category_title</option>";
    
                        }
                        ?>
    
                    </select>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <select name="product_brands" id="" class="form-select" required>
                        <option value="">Select Brands</option>
                        <?php
                        $select_query="Select * from `brands`";
                        $result_query=mysqli_query($conn,$select_query);
                        while($row=mysqli_fetch_assoc($result_query))
                        {
                            $brand_title=$row['brand_title'];
                            $brand_id=$row['brand_id'];
                            echo "<option value='$brand_id'>$brand_title</option>";
    
                        }
                        ?>
                    </select>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <select name="types" id="" class="form-select" required>
                        <option value="">Helmets/Accessory</option>
                        <option value="helmets">Helmets</option>
                        <option value="accessory">Accessory</option>
                        </select>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <label for="product_image" class="form-label">Product Image</label>
                    <input type="file" name="product_image" id="product_image" class="form-control" required>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <label for="product_price" class="form-label">Product Price</label>
                    <input type="text" name="product_price" id="product_price" class="form-control" placeholder="Product Price" autocomplete="off" required>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <label for="product_quantity" class="form-label">Product Quantity</label>
                    <input type="number" name="product_quantity" id="product_quantity" class="form-control" placeholder="Product Price" autocomplete="off" required>
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                    <input type="submit" name="insert_product" class="btn btn-info mb-3 px-3" value="Inset products">
                </div>
                <div class="form-outline mb-4 w-50 m-auto">
                <button class="bg-info text-dark"><a class="text-dark" href="v_index.php">Go to home</a></button>
                </div>
                
            </form>
        </div>
    <?php
    }
    else
    {
        echo  '<script>
                window.location.href = "vendorPage.php";
                alert("login 1st....")
                </script>';        

    }                      
?>    
</body>
</html>