<?php

    include('conn.php');
    session_start();

    $s= $_SESSION['name'];
    global $s;
    if($_SESSION['name']!=NULL)
     {
        if (isset($_POST['submit']))
        {
           
            
            $name=$_POST['uname'];
            $description=$_POST['description'];
            $address =$_POST['address'];
            $ph =$_POST['ph'];
    
            $insert="INSERT INTO `services` (username,name,description,address,ph_no) VALUES ('$s','$name','$description','$address','$ph')"; 
                $result_query=mysqli_query($conn,$insert);
                if($result_query)
                {
                    echo  '<script>
                    window.location.href = "home.php";
                    alert("Successfully requested for a service \n Our service  team will be contact in you");
                </script>';
                }
                else
                {
                    echo  '<script>
                            window.location.href = "services.php";
                            alert("Order not placed try again.");
                        </script>';
                }
        } 
    }
    else
    {
        echo  '<script>
        window.location.href = "loginPage.php";
        alert("Login 1st!!")
        </script>';
    }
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
    h1
        {
            text-align: center;
            font-weight: bold;
            font-size: 60px;
            color: rgb(31, 87, 45);
        }
    </style>
       
</head>
<body>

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
  <br><br><br>
    <h1 class="head">Request Services</h1>
    <form action="" method="post">
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="uname" class="form-label">Name</label>
                <input type="text" name="uname" id="uname" class="form-control" placeholder="Name" autocomplete="off" required>
            </div>
            <!-- <div class="form-outline mb-4 w-50 m-auto">
                <label for="" class="form-label">Services</label>
                <select name="types" id="" class="form-select">
                    <option value="">Service or Maita</option>
                    <option value="helmets">Helmets</option>
                    <option value="accessory">Accessory</option>
                    </select required>
            </div> -->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="description" class="form-label">Description</label>
                <textarea class="p-2" name="description" id="description" rows="2" cols="94" placeholder="Describe the service you needed" required></textarea>
            </div>
 
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="address" class="form-label">Address</label><br>
                <textarea class="p-2" name="address" id="address" rows="4" cols="94" placeholder="Enter your address" required></textarea>

            </div>
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="ph" class="form-label">Phone Number</label><br>
                <input class="p-2" type="tel" name="ph" id="ph" placeholder="Enter Phone Number" maxlength="10"  onkeypress="return onlyNumberKey(event)" autocomplete="off" required>
            </div>
            <div class="form-outline mb-4 w-50 m-auto">
                <input type="submit" name="submit" class="btn btn-info mb-3 px-3" value="Request Service">
            </div>
            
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
</body>
</html>