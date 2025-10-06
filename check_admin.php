<?php
	session_start(); 
	if(isset($_SESSION['admin']) || $_SESSION['admin']==true) {
	header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/publication_admin.php");
	exit;
}
?>