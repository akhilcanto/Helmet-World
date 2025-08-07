<?php
    include("../conn.php");
    if(isset($_POST['insert_brand']))
    {

        $brand_title=$_POST['brand_title'];

        $select_query="Select * from `brands` where brand_title='$brand_title'";
        $result_select = mysqli_query($conn, $select_query);
        $number=mysqli_num_rows($result_select);
        if($number>0)
        {
            echo  "<script>alert('Already exisit this Brands')</script>";
        }
        else
        {
            $insert_query = "INSERT INTO brands(brand_title) VALUES('$brand_title')";
            // $insert_query="insert into 'categories'(category_title) values ('$category_title')";
            $result = mysqli_query($conn, $insert_query);
            if($result)
            {
               echo  "<script>alert('Brands has inserted')</script>";
            }
            else
            {
                echo "Not inserted";
            }
        }
    }
?>


<h2 class="text-center">Insert Brands</h2>

<form action="" method="post" class="mb-2">
    <div class="input-group w-90 mb-2">
        <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-receipt bg-info"></i></span>
        <input type="text" class="form-control" name="brand_title" placeholder="Insert brands" aria-label="brands" aria-describedby="basic-addon1">
    </div>
    <div class="input-group w-10 mb-2 m-auto">
        <input type="submit" class="bg-info border-0 p-2 my-3" name="insert_brand" value="Insert Brands">
    </div>
</form>