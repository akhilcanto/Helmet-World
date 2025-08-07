<?php

session_start();

    $_SESSION['name']=NULL;
    echo "  <script>
                window.location.href = 'loginPage.php';
            </script> ";

?>