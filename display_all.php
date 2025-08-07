<?php

  include('conn.php');
  include('functions/common_function.php');
  session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helmet Shop</title>
    <link rel="stylesheet" href="./css/styles1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
      nav{
    width: 100%;
    height: 75px;
    background-color:#000000e2;
    color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0px 10px;
    position: static;
    top: 0;
    z-index: 1;
    text-decoration: none;
    /* margin: 0 1rem; */
    }
    </style>
</head>
<body>
<?php
    $s= $_SESSION['name'];
    global $s;
  ?>
  <div class="">
    <nav>
      <div class="logo">Helmet World </div>
        <ul class="menu">   
          <li><a href="">Welcome<?php echo "  $s"?> </a></li>
          <li><a href="home.php">Home</a></li>
          <li><a href="display_all.php">Products</a</li>
          <li><a href="#footer">Contact</a></li>
          <li><a href="user_order.php">Orders</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
        <div class="search1">
          <form action="search_product.php" method="get">
            <input type="search" name="search_data" placeholder="Search">
            <!-- <button type="submit">Go</button> -->
             <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
          </form>
        </div>
    </nav>
  </div>

<hr>  

  <!-- Product -->
  <div class="row px-4" id="row">
    <div class="col-md-10">
      <div class="row">
      
      <!-- product fetch  -->
      <?php

        // calling product function 
        
        get_all_products();

        get_unique_categories();
        
        get_unique_brands();


      ?>

        
        <!-- row end -->
      </div>
      <!-- col end  -->
    </div>
    <div class="m col-md-2 p-0">
      <!-- top brands sideil ullathu -->
      <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-dark">
        <a href="#" class="nav-link text-light"><h4>Top Brands</h4></a>
      </li>

      <?php
        getbrands();
      ?>
     
    </ul>

    <!-- categories sidil ullathu -->
    <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-dark">
        <a href="#" class="nav-link text-light"><h4>categories</h4></a>
      </li>
      <?php
        getcategories();
      ?> 
    </ul>
    </div>

  </div>

  <footer id="footer">
    <p>&copy; 2024 Helmet World. All rights reserved.</p>
  </footer>

  <script src="scripts.js"></script>
</body>
</html>

