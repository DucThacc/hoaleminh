<?php
//$db_conn = new COM("ADODB.Connection"); 

$connstr = "DRIVER={Microsoft Access Driver (*.mdb)}; DBQ=". realpath("./db/webDB.mdb")."; Uid=admin; Pwd=123456;";  
$db_conn = odbc_connect($connstr,"","",SQL_CUR_USE_ODBC );   
$tbl = "publications";
 // Check connection
 if (!$db_conn)
   {
   exit("Connection Failed: " . $db_conn);
   }
$username = $_POST['username'];
$password = $_POST['password'];

$sql_logon="SELECT * FROM users WHERE user_name='" . $username . "' AND passwd='" . $password . "'" ;
if (!odbc_exec($db_conn,$sql_logon)) {
	session_start(); 
	$_SESSION['admin'] = false;
	header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/logon_error.php"); /* Redirect browser */
	odbc_close($db_conn);
	exit();
} else {
session_start(); 
$_SESSION['admin'] = true;
header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/index_admin.php"); /* Redirect browser */
odbc_close($db_conn);
exit();
}

 ?>
