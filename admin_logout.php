<?php
include 'connect.php';
setCookie('seller_id', '', time() - 1, '/');

header('location:../admin panel/login.php');
?>