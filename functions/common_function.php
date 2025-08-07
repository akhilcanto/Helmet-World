<?php
    include("./conn.php");
   

    // getting products
    
    function getproducts()
    {
        global $conn;

        // condition to isset or not 
        if(!isset($_GET['category']))
        {
         if(!isset($_GET['brand']))
         {    
            // $select_query="Select * from `products` where type=helmets";
            // $result = mysqli_query($conn, $sql);



            // random akan
            $select_query="SELECT * FROM `products` WHERE type='helmets' order by rand() limit 0,6";
            $result_query=mysqli_query($conn,$select_query);
            // $row=mysqli_fetch_assoc($result_query);
            // echo $row['product_title'];
            echo "  <h1 class='head'>Helmets</h1>";

             while($row=mysqli_fetch_assoc($result_query))
            {   
                $quantity=$row['quantity'];    
                if($quantity>0)
                {
                    $product_id=$row['product_id'];   
                    $product_title=$row['product_title'];    
                    $product_description=$row['product_description'];    
                    $category_id=$row['category_id'];    
                    $brand_id=$row['brand_id'];    
                    $product_image=$row['product_image'];    
                    $product_price=$row['product_price']; 
                    $product_status=$row['status'];    
                    if($product_status=="approved")
                    {
                        echo "  <div class='col-md-4 mb-2'> 
                                    <div class='card'>
                                        <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                        <div class='card-body'>
                                            <h5 class='card-title'>$product_title</h5>
                                            <p class='card-text'>$product_description</p>
                                            <h5 class='card-title'>Price $product_price</h5><br>
                                            <a href='delivery_details.php?product_id=$product_id' class='btn btn-info'>Buy now</a>
                                        </div>
                                    </div>
                                </div>    ";
                    }
                }
            }
         }   
        }
    }

    function getaccessory()
    {
        global $conn;

        // condition to isset or not 
        if(!isset($_GET['category']))
        {
         if(!isset($_GET['brand']))
         {    
            // $select_query="Select * from `products` where type=helmets";
            // $result = mysqli_query($conn, $sql);



            // random akan
            $select_query="SELECT * FROM `products` WHERE type='accessory' order by rand() limit 0,6";
            $result_query=mysqli_query($conn,$select_query);
            // $row=mysqli_fetch_assoc($result_query);
            // echo $row['product_title'];
            echo "   <hr>
                        <h1 class='head pt-5'>Accessory</h1> <hr>";
             while($row=mysqli_fetch_assoc($result_query))
            {   
                
                $quantity=$row['quantity'];    
                if($quantity>0)
                {                    $product_id=$row['product_id'];   
                    $product_title=$row['product_title'];    
                    $product_description=$row['product_description'];    
                    $category_id=$row['category_id'];    
                    $brand_id=$row['brand_id'];    
                    $product_image=$row['product_image'];    
                    $product_price=$row['product_price'];    
                    echo "  <div class='col-md-4 mb-2'> 
                                <div class='card'>
                                    <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                    <div class='card-body'>
                                        <h5 class='card-title'>$product_title</h5>
                                        <p class='card-text'>$product_description</p>
                                        <h5 class='card-title'>Price $product_price</h5><br>
                                        <a href='delivery_details.php?product_id=$product_id' class='btn btn-info'>Buy now</a>
                                    </div>
                                </div>
                            </div>    ";
                }
            }
         }   
        }
    }


    // getting every product in database
    function get_all_products()
    {
        global $conn;

        // condition to isset or not 
        if(!isset($_GET['category']))
        {
         if(!isset($_GET['brand']))
         {    
            // random akan
            $select_query="Select * from `products` order by rand()";
            $result_query=mysqli_query($conn,$select_query);
            // $row=mysqli_fetch_assoc($result_query);
            // echo $row['product_title'];
             while($row=mysqli_fetch_assoc($result_query))
            {   
                $quantity=$row['quantity'];    
                if($quantity>0)
                {
                    $product_id=$row['product_id'];   
                    $product_title=$row['product_title'];    
                    $product_description=$row['product_description'];    
                    $category_id=$row['category_id'];    
                    $brand_id=$row['brand_id'];    
                    $product_image=$row['product_image'];    
                    $product_price=$row['product_price'];    
                    $product_status=$row['status'];    
                    if($product_status=="approved")
                    {
                    echo "  <div class='col-md-4 mb-2'> 
                                <div class='card'>
                                    <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                    <div class='card-body'>
                                        <h5 class='card-title'>$product_title</h5>
                                        <p class='card-text'>$product_description</p>
                                        <h5 class='card-title'>Price $product_price</h5><br>
                                        <a href='delivery_details.php?product_id=$product_id' class='btn btn-info'>Buy now</a>
                                    </div>
                                </div>
                            </div>    ";
                    }      
                } 
            }
         }   
        }
    }

    // getting unique categories
    function get_unique_categories()
    {
        global $conn;
        if(isset($_GET['category']))
        {
            $category_id=$_GET['category'];
        
            // random akan
            $select_query="Select * from `products` where category_id=$category_id";
            $result_query=mysqli_query($conn,$select_query);

            // count number of row 
            $num_of_rows=mysqli_num_rows($result_query);
            if($num_of_rows==0)
            {
                echo "<h2 class='text-center text-danger'>No stock available for this category</h2>";
            }

            while($row=mysqli_fetch_assoc($result_query))
            {
                $quantity=$row['quantity'];    
                if($quantity>0)
                {                    $product_id=$row['product_id'];   
                    $product_title=$row['product_title'];    
                    $product_description=$row['product_description'];    
                    $category_id=$row['category_id'];    
                    $brand_id=$row['brand_id'];    
                    $product_image=$row['product_image'];    
                    $product_price=$row['product_price'];    
                    echo "  <div class='col-md-4 mb-2'> 
                                <div class='card'>
                                    <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                    <div class='card-body'>
                                        <h5 class='card-title'>$product_title</h5>
                                        <p class='card-text'>$product_description</p>
                                        <a href='delivery_details.php?product_id=$product_id' class='btn btn-info'>Buy now</a>
                                    </div>
                                </div>
                            </div>    ";
                }
            }
            echo " <script>
        window.location.href = '#row';
        </script> ";
            
        }
        
    }

    // getting unique brand
    function get_unique_brands()
    {
        global $conn;
        if(isset($_GET['brand']))
        {
            $brand_id=$_GET['brand'];
        
            // random akan
            $select_query="Select * from `products` where brand_id=$brand_id";
            $result_query=mysqli_query($conn,$select_query);

            // count number of row 
            $num_of_rows=mysqli_num_rows($result_query);
            if($num_of_rows==0)
            {
                echo "<h2 class='text-center text-danger'>No stock available for this brand</h2>";
            }

            while($row=mysqli_fetch_assoc($result_query))
            {
                $quantity=$row['quantity'];    
                if($quantity>0)
                {                    $product_id=$row['product_id'];   
                    $product_title=$row['product_title'];    
                    $product_description=$row['product_description'];    
                    $category_id=$row['category_id'];    
                    $brand_id=$row['brand_id'];    
                    $product_image=$row['product_image'];    
                    $product_price=$row['product_price'];    
                    echo "  <div class='col-md-4 mb-2'> 
                                <div class='card'>
                                    <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                    <div class='card-body'>
                                        <h5 class='card-title'>$product_title</h5>
                                        <p class='card-text'>$product_description</p>
                                        <a href='delivery_details.php?product_id=$product_id' class='btn btn-info'>Buy now</a>
                                    </div>
                                </div>
                            </div>    ";
                }
            }
            echo " <script>
        window.location.href = '#row';
        </script> ";
            
        }
    }
                

       



    // dispaly sidil ullathu
    function getbrands()
    {
        global $conn;

        $select_brands="Select * from `brands`";
        $result_brands=mysqli_query($conn, $select_brands);
        // $row_data=mysqli_fetch_assoc($result_brands);
        // echo $row_data['brand_title'];
        
        while($row_data=mysqli_fetch_assoc($result_brands))
        {
          $brand_title=$row_data['brand_title'];
          $brand_id=$row_data['brand_id'];
          echo "<li class='nav-item'>
        <a href='home.php?brand=$brand_id' class='nav-link text-dark' > $brand_title</a>
      </li>";

        }
    }


    // display categories
    function getcategories()
    {
        global $conn;
        $select_categories="Select * from `categories`";
        $result_categories=mysqli_query($conn, $select_categories);
        // $row_data=mysqli_fetch_assoc($result_brands);
        // echo $row_data['brand_title'];
        while($row_data=mysqli_fetch_assoc($result_categories))
        {
          $categories_title=$row_data['category_title'];
          $categories_id=$row_data['category_id'];
          echo "<li class='nav-item'>
        <a href='home.php?category=$categories_id' class='nav-link text-dark'>$categories_title</a>
      </li>";

        }
    }



    // product search

    function search_product()
    {
        
        global $conn;
        if(isset($_GET['search_data_product']))
        $search_data_value=$_GET['search_data'];
        {
            $search_query="Select * from `products` where product_keywords like '%$search_data_value%'";
            
            //  %  %  evide annu apple athu kittan ex green apple

            $result_query=mysqli_query($conn,$search_query);
           

            $num_of_rows=mysqli_num_rows($result_query);
            if($num_of_rows==0)
            {
                echo "<h2 class='text-center text-danger'>No results found match !</h2>";
            }


             while($row=mysqli_fetch_assoc($result_query))
            {   
                $quantity=$row['quantity'];    
                if($quantity>0)
                {                         
                    $product_id=$row['product_id'];   
                    $product_title=$row['product_title'];    
                    $product_description=$row['product_description'];    
                    $category_id=$row['category_id'];    
                    $brand_id=$row['brand_id'];    
                    $product_image=$row['product_image'];    
                    $product_price=$row['product_price'];    
                    echo "  <div class='col-md-4 mb-2'> 
                                <div class='card'>
                                    <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
                                    <div class='card-body'>
                                        <h5 class='card-title'>$product_title</h5>
                                        <p class='card-text'>$product_description</p>
                                        <h5 class='card-title'>Price $product_price</h5><br>
                                        <a href='delivery_details.php?product_id=$product_id' class='btn btn-info'>Buy now</a>
                                    </div>
                                </div>
                            </div>    ";
                }               
            }
            if($quantity==0)
            {
                echo "<h2 class='text-center text-danger'>Stock not available right now!</h2>";
            }
        }
        echo " <script>
        window.location.href = '#row';
        </script> ";
    }

?>