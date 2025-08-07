<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/a222bb7d6d.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
        .nav-item
        {
            margin-right:50px;
        }
    </style>
</head>
<body>

    <!-- navigation bar annu -->
    <div class="container-fluid p-0">
            <nav class="navbar navbar-expand-lg navbar-light bg-secondary">
                <div class="container-fluid">
                    <h1>Helmet World</h1>
                    <nav class="navbar navbar-expand-lg">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="" class="nav-link text-light">Welcome</a>
                            </li>
                            <li class="nav-item">
                                <a href="admin_logout.php" class="nav-link text-light">Logout</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </nav>    
            <div class="bg-light">
                <h3 class="text-center p-2">Manage details </h3>
            </div>

            <div class="row">
                <div class="col-md-12 bg-secondary p-1 d-flex align-items-center">
                     <div class="px-5">
                        <a href="#"><img src="../photos/hel1.jpg" alt="" class="admin_image"></a>
                        <p class="text-light text-center">Admin</p>
                    </div>
                    <div class="button text-center">
                        <button class="my-3"><a href="insert_product.php" class="nav-link text-light my-1">Insert product</a></button>
                        <button><a href="manage_product.php" class="nav-link text-light my-1">Product managemet</a></button>
                        <button><a href="manage_vendor.php" class="nav-link text-light my-1">Vendor managemet</a></button>
                        <button><a href="manage_user.php" class="nav-link text-light my-1">User managemet</a></button>
                        <button><a href="display_orders.php" class="nav-link text-light my-1">Orders</a></button>
                        <button><a href="index.php?insert_categories" class="nav-link text-light my-1">insert categories</a></button>
                        <button><a href="index.php?insert_brands" class="nav-link text-light my-1">Insert Brands</a></button><br>
                        <button class="my-3"><a href="approve_vendor.php" class="nav-link text-light my-1">Vendor Approval</a></button>
                        <button><a href="approve_product.php" class="nav-link text-light my-1">Product Approval</a></button>
                        <button><a href="service_request.php" class="nav-link text-light my-1">Services Request</a></button>
                        <button><a href="low_products.php" class="nav-link text-light my-1">Stock Low Products</a></button>


                    </div>
                </div>
            </div>
    </div>  

    <div class="container my-3">
        <?php
            if(isset($_GET['insert_categories']))
            {
                include('insert_categories.php');
            }
            if(isset($_GET['insert_brands']))
            {
                include('insert_brands.php');
            }
        ?>
    </div>

    <footer>
    <p>&copy; 2024 Helmet World. All rights reserved.</p>
  </footer>
</body>
</html>