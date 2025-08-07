<?php

session_start();

    $_SESSION['vendor_name']=NULL;
    echo "  <script>
                window.location.href = 'vendorPage.php';
            </script> ";

?>