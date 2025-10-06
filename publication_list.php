<?php
$sql_book="SELECT * FROM " . $tbl . " WHERE type=0";
$rs_book = odbc_exec($db_conn,$sql_book); 
$sql_journal="SELECT * FROM " . $tbl . " WHERE type=1";
$rs_journal = odbc_exec($db_conn,$sql_journal);
$sql_conference ="SELECT * FROM " . $tbl . " WHERE type=2";
$rs_conference = odbc_exec($db_conn,$sql_conference);
$sql_poster ="SELECT * FROM " . $tbl . " WHERE type=3";
$rs_poster = odbc_exec($db_conn,$sql_poster);

if (!$rs_book or !$rs_journal )
   {
   exit("Error in SQL");
   }
//Book Chapters
echo "<table width='100%'  border='0' cellspacing='0' cellpadding='0' id='table_content'>
  <tr>
    <td colspan=2><h2>Book Chapters</h2></td>
  </tr>";
 $i = 0;
 while(odbc_fetch_row($rs_book))
   {
   	$i = $i + 1;
	$type = odbc_result($rs_book,"type");
   	$authors = odbc_result($rs_book,"authors");
	$title = odbc_result($rs_book,"tittle");
	$pub_date = odbc_result($rs_book,"publishDate");	
 	$book = odbc_result($rs_book,"book");
	$publisher = odbc_result($rs_book,"publisher");
   echo "
  <tr>
    <td valign='top' width=20>" . $i . ". </td>
	<td>" . $authors . ", " . $title . ", <i>" . $book . "</i>, " . $publisher . ", " . $pub_date . "</td>
  	</tr>";
   }
echo "</table> ";
echo "<p> </p>"; echo "<p> </p>";
//Journals
echo "<table width='100%'  border='0' cellspacing='0' cellpadding='0' id='table_content'>
  <tr>
    <td colspan=2><h2>Journals</h2></td>
  </tr>";
 $i = 0;
 while(odbc_fetch_row($rs_journal))
   {
   	$i = $i + 1;
	$type = odbc_result($rs_journal,"type");
   	$authors = odbc_result($rs_journal,"authors");
	$title = odbc_result($rs_journal,"tittle");
	$pub_date = odbc_result($rs_journal,"publishDate");	
 	$journal = odbc_result($rs_journal,"journal");
   echo "
  <tr>
    <td valign='top' width=20>" . $i . " . </td>
	<td>" . $authors . ", " . $title . ", <i>" . $journal . "</i>, " . $pub_date . "</td>
  	</tr>";
   }
echo "</table> ";
echo "<p> </p>"; echo "<p> </p>";
//Conferences
echo "<table width='100%'  border='0' cellspacing='0' cellpadding='0' id='table_content'>
  <tr>
    <td colspan=2><h2>Conferences</h2></td>
  </tr>";
 $i = 0;
 while(odbc_fetch_row($rs_conference))
   {
   	$i = $i + 1;
	$type = odbc_result($rs_conference,"type");
   	$authors = odbc_result($rs_conference,"authors");
	$title = odbc_result($rs_conference,"tittle");
	$pub_date = odbc_result($rs_conference,"publishDate");	
 	$conference = odbc_result($rs_conference,"conference");
	$venue = odbc_result($rs_conference,"venue");
   echo "
  <tr>
    <td valign='top' width=20>" . $i . ". </td>
	<td>" . $authors . ", " . $title . ", <i>" . $conference . "</i>, " . $venue . ", " . $pub_date . "</td>
  	</tr>";
   }
echo "</table> ";
echo "<p> </p>"; echo "<p> </p>";

//Posters
echo "<table width='100%'  border='0' cellspacing='0' cellpadding='0' id='table_content'>
  <tr>
    <td colspan=2><h2>Posters</h2></td>
  </tr>";
 $i = 0;
 while(odbc_fetch_row($rs_poster))
   {
   	$i = $i + 1;
	$type = odbc_result($rs_poster,"type");
   	$authors = odbc_result($rs_poster,"authors");
	$title = odbc_result($rs_poster,"tittle");
	$pub_date = odbc_result($rs_poster,"publishDate");	
 	$poster = odbc_result($rs_poster,"conference");
   echo "
  <tr>
    <td valign='top' width=20>" . $i . "</td>
	<td>" . $authors . "," . $title . ",<i>" . $poster . "</i>, " . $pub_date . "</td>
  	</tr>";
   }
echo "</table> ";

?>

