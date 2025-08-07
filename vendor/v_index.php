<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <style>
        *{
            text-align:center;
    margin: 0;
    padding: 0;

}

    /* ul{
    float: left;
    display: flex;
    justify-content: center;
    align-items: center;
} */

/* ul li{
    list-style: none;
    margin-left: 62px;
    margin-top: 27px;
    font-size: 14px;

} */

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
/* h1
{
    text-align: center;
    color: #000000;
    font-weight: bold;
    font-size: 60px;
} */
 button
 {
    font-size: 30px;
    width: 300px;
    background-color: rgb(0, 0, 0);
 }
 .nav-link
{
    color: #fff;
    background-color: rgb(0, 0, 0);
}
.b
{
    margin: 10px 100px;

}
    </style>
</head>
<body>
    <nav>
      <div class="logo">Helmet World</div>
        <ul class="menu">   
          <!-- <li><a href="v_index.php">Home</a></li> -->
          <li><a href="vendor_logout.php">Logout</a></li>
        </ul>
        <div class="search1">
         
        </div>
    </nav>
   <div class="row_1 text-center">
    <button class="b"><a href="upload_product.php" class="nav-link text-light my-1">Upload Product</a></button>
   </div>
</body>
</html>