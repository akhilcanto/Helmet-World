<?php
session_start();
echo "Welcome  ".$_SESSION['name']."<br>";
// echo "passworf  ".$_SESSION['password'];
echo "Welcome   ".$_SESSION['admin_name']."<br>";
echo "Welcome   ".$_SESSION['vendor_name']."<br>";

?>