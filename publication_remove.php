<?php
	session_start(); 
	if(!isset($_SESSION['admin']) || $_SESSION['admin']!=true) {
	header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/logon_error.php");
	exit;
}
?>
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

$rid = $_GET["rid"];
#echo "rid: " . $rid;

$sql_remove="DELETE FROM publications WHERE ID=" . $rid;
if (!odbc_exec($db_conn,$sql_remove)) {
	echo "SQL execution error !"; 
}

 odbc_close($db_conn);
# echo "Done !!!"
header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/publication_admin.php"); /* Redirect browser */
exit();
 ?>
