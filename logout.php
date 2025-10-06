<?php
//$db_conn = new COM("ADODB.Connection"); 
session_start(); 

if (isset($_SESSION['admin'])) {

unset($_SESSION['admin']);

}

header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/index.php");


 ?>
