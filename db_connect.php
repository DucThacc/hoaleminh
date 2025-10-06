<?php
//session_start(); 
//$db_conn = new COM("ADODB.Connection");  
$connstr = "DRIVER={Microsoft Access Driver (*.mdb)}; DBQ=". realpath("./db/webDB.mdb")."; Uid=admin; Pwd=123456;";  
$db_conn = odbc_connect($connstr,"","",SQL_CUR_USE_ODBC );   
$tbl = "publications";
 // Check connection
 if (!$db_conn)
   {
   exit("Connection Failed: " . $db_conn);
   }
?>