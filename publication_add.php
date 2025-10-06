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
$type = $_POST['type'];
if(isset ($_POST['authors'])) { $authors = $_POST["authors"]; } else { $authors = "n/a"; }
if(isset ($_POST['tittle'])) { $tittle = $_POST["tittle"]; } else { $tittle = "n/a"; }
if(isset ($_POST['journal'])) { $journal = $_POST["journal"]; } else { $journal = "n/a"; }
if(isset ($_POST['conference'])) { $conference = $_POST["conference"]; } else { $conference = "n/a"; }
if(isset ($_POST['book'])) { $book = $_POST["book"]; } else { $book = "n/a"; }
if(isset ($_POST['publish_date'])) { $publish_date = $_POST["publish_date"]; } else { $publish_date = "n/a"; }
if(isset ($_POST['venue'])) { $venue = $_POST["venue"]; } else { $venue = "n/a"; }
if(isset ($_POST['publisher'])) { $publisher = $_POST["publisher"]; } else { $publisher = "n/a"; }
if(isset ($_POST['url'])) { $url = $_POST["url"]; } else { $url = "n/a"; }

$sql_insert="INSERT INTO publications (type, authors, tittle, journal, conference, book, publishDate, venue, publisher, url) 
			VALUES (" . $type . ", '" . $authors . "', '" . $tittle . "', '" . $journal . "', '" . $conference . "', '" . $book . "', '" . $publish_date . "', '" . $venue . "', '" . $publisher . "', '" . $url ."' )" ;
if (!odbc_exec($db_conn,$sql_insert)) {
	echo "SQL execution error !"; 
}

 odbc_close($db_conn);
# echo "Done !!!"
header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/publication_admin.php"); /* Redirect browser */
exit();
 ?>
