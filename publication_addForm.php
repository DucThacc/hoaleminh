<?php
	session_start(); 
	if(!isset($_SESSION['admin']) || $_SESSION['admin']!=true) {
	header("Location: http://" . $_SERVER['HTTP_HOST'] . "/hoaleminh/logon_error.php");
	exit;
}
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="css/style.css" rel="stylesheet" type="text/css" />
<title>Le Minh Hoa</title>
<script type="text/javascript">
function disableFields(field)
{
	document.forms["addForm"][field].disabled = true;
		
}
function enableField()
{
	var type = document.getElementById("type").selectedIndex;
	switch (type) 
	{
	case 0:
	document.addForm.book.disabled = false;
	disableFields("journal");
	disableFields("conference");
	disableFields("location");
	break;
	case 1:
	document.addForm.journal.disabled = false;
		disableFields("book");
	disableFields("conference");
	disableFields("publisher");
	break;
	case 2:
	document.addForm.conference.disabled = false;
		disableFields("book");
	disableFields("journal");
	disableFields("publisher");
	break;
	default:
	disableFields("book");
	disableFields("journal");
	disableFields("conference");
	break;
	}
		
}
function validateForm() {
	var x = document.forms["addForm"]["tittle"].value;
	if (x==null || x=="")
  	{
  	alert("The tittle must be filled out");
  	return false;
  	}
}

</script>

</head>

<body onLoad="disableFields('book');disableFields('conference');">
<div align="center">
<table border="0" width="1000" cellspacing="0" cellpadding="0" align="center" style="border:solid 0px #EAE6E6;">
  <tr>
    <?php include ("header.php"); ?>
  </tr>
  <tr>
    <?php include ("menu.php"); ?>
	
  </tr>
  <tr>
    <td height="100%" valign="top">
	<table width="100%" height="600" border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
        <tr>
          <td width="200" valign="top"><?php include ("left_menu_admin.php"); ?>
          </td>
          <td valign="top"><div id=content_headline>
              <?php include ("update.php"); ?>
              <hr>
            </div>
              <div id=td_content>
                <table width="372" height="100%" border="0" align="center" cellpadding="0" cellspacing="0">
					
					<tr>
						<td id="left_menu_content">
						<h2>New publication information </h2>
						<div id="left_menu_subcontent">
						<form name="addForm" action="publication_add.php" method="post" onSubmit="return validateForm();">
						<table>
						<tr>
						<td >Type</td>
						<td><select id="type" name="type" onChange="enableField();">
						  <option value="0">Book</option>
						  <option value="1" selected>Journal</option>
						  <option value="2">Conference</option>
						  <option value="3">Poster</option>
						  <option value="4">Others</option>
						  </select></td>
						</tr>
						<tr>
						<td>Authors</td>
						<td><input name="authors" type="text" value="" size="30"></td>
						</tr>
						<tr>
						<td>Tittle</td>
						<td><input name="tittle" type="text" value="" size="70"></td>
						</tr>
						<tr>
						<td>Book</td>
						<td><input name="book" type="text" value="" size="30"></td>
						</tr>
						<tr>
						  <td>Publisher</td>
						  <td><input type="text" name="publisher"></td>
						  </tr>
						<tr>
						<td>Journal</td>
						<td><input name="journal" type="text" value="" size="30"></td>
						</tr>
						
						
						<tr>
						<td>Conference</td>
						<td><input name="conference" type="text" value="" size="30"></td>
						</tr>
						<tr>
						<td>Location</td>
						<td><input name="location" type="text" value="" size="30"></td>
						</tr>
						
						<tr>
						  <td>URL</td>
						  <td><input type="text" name="url"></td>
						  </tr>
						<tr>
						<td>Date</td>
						<td><input name="publish_date" type="text" value="" size="10"></td>
						</tr>
						
						</table>
						 <input type="submit" name="SubmitButton" value="Submit">
                 		 <input type="reset" name="CancelButton" value="Reset" onClick="disableFields('book');disableFields('conference');">
						</form>   
						</div>						
					  </td>
  </table>

            </div></td>
          <td width="200" valign="top"><?php include ("right_menu.php"); ?>
          </td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <?php include("footer.php"); ?>
  </tr>
</table>
</div>
</body>

</html>