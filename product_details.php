<?php

  include('conn.php');
  include('functions/common_function.php');


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helmet Shop</title>
    <link rel="stylesheet" href="./css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>
<body>
  <div class="">
    <nav>
      <div class="logo">Helmet World</div>
        <ul class="menu">   
          <li><a href="#ak">Home</a></li>
          <li><a href="display_all.php">Products</a</li>
          <li><a href="#footer">Contact</a></li>
        </ul>
        <div class="search1">
        <form action="search_product.php?#row" method="get">
            <input type="search" name="search_data" placeholder="Search">
            <!-- <button type="submit">Go</button> -->
             <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
          </form>
        </div>
    </nav>
  </div>
    <hr class="mt-5">


  <!-- Product -->
  <div class="row px-4" id="row">
    <div class="col-md-10">
      <div class="row">

        <!-- <div class="col-md-4">
          <div class='card'>
            <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
            <div class='card-body'>
                <h5 class='card-title'>$product_title</h5>
                <p class='card-text'>$product_description</p>
                <h5 class='card-title'>Price $product_price</h5><br>
                <a href='#' class='btn btn-info'>Buy now</a>
                <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>view more</a>
            </div>
          </div>
        </div> -->

        <div class="col-md-8">
          <div class="row">
            <div class="col-md-0">
              <!-- <h4 class="text-center text-info mb-5">Rlated product</h4> -->
            </div>
            <!-- <div class="col-md-6">
              <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>
            </div>
            <div class="col-md-6">
              <img src='./admin/product_images/$product_image' class='card-img-top' alt=' $product_title'>   
            </div> -->

          </div> 
        </div>
      
      <!-- product fetch  -->
      <?php

        // calling product function 
        
        productdetails();
        get_unique_categories();
        
        get_unique_brands();


      ?>

        
        <!-- row end -->
      </div>
      <!-- col end  -->
    </div>
    <div class="col-md-2 bg-secondary p-0">
      <!-- top brands sideil ullathu -->
      <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="#" class="nav-link text-light"><h4>Top Brands</h4></a>
      </li>

      <?php
        getbrands();
      ?>
     
    </ul>

    <!-- categories sidil ullathu -->
    <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="#" class="nav-link text-light"><h4>categories</h4></a>
      </li>
      <?php
        getcategories();
      ?> 
    </ul>
    </div>

  </div>

  <footer id="footer">
    <p>&copy; 2024 Helmet Shop. All rights reserved.</p>
  </footer>

  <script src="scripts.js"></script>
</body>
</html>

