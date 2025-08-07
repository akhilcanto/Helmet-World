<?php
session_start();

        $_SESSION['admin_name']=NULL;
        echo "  <script>
                    window.location.href = 'admin_login.php';
                </script> ";
?>